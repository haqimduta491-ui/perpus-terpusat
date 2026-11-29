<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController
{
    public const MAKS_PINJAMAN_AKTIF = 3;

    public function store(Request $request, Book $book)
    {
        $userId = $request->user()->id;

        $hasil = DB::transaction(function () use ($userId, $book) {
            // Kunci baris user supaya dua permintaan dari user yang sama diproses bergantian.
            User::whereKey($userId)->lockForUpdate()->first();
            $buku = Book::whereKey($book->id)->lockForUpdate()->first();

            if (! $buku || $buku->status_asal !== 'tersedia') {
                return ['galat', 'Buku ini sedang dipinjam di perpustakaan asal.'];
            }

            if (Loan::where('book_id', $buku->id)->aktif()->exists()) {
                return ['galat', 'Buku ini sudah dipesan atau dipinjam orang lain.'];
            }

            $jumlahAktif = Loan::where('user_id', $userId)->aktif()->count();
            if ($jumlahAktif >= self::MAKS_PINJAMAN_AKTIF) {
                return ['galat', 'Batas peminjaman tercapai: maksimal ' . self::MAKS_PINJAMAN_AKTIF . ' pinjaman aktif.'];
            }

            $loan = new Loan();
            $loan->user_id = $userId;
            $loan->book_id = $buku->id;
            $loan->status = 'requested';
            $loan->tanggal_pinjam = now();
            $loan->batas_ambil = now()->addDays(2);
            $loan->save();

            return ['pesan', 'Pengajuan berhasil. Ambil bukunya sebelum ' . $loan->batas_ambil->format('d-m-Y H:i') . '.'];
        });

        return redirect('/')->with($hasil[0], $hasil[1]);
    }
}