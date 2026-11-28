<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController
{
    public function store(Request $request, Book $book)
    {
        $hasil = DB::transaction(function () use ($request, $book) {
            // Kunci baris buku ini sampai transaksi selesai.
            $buku = Book::whereKey($book->id)->lockForUpdate()->first();

            if ($buku->status_asal !== 'tersedia') {
                return ['galat', 'Buku ini sedang dipinjam di perpustakaan asal.'];
            }

            if ($buku->loans()->aktif()->exists()) {
                return ['galat', 'Buku ini sudah dipesan atau dipinjam orang lain.'];
            }

            Loan::create([
                'user_id'        => $request->user()->id,
                'book_id'        => $buku->id,
                'status'         => 'requested',
                'tanggal_pinjam' => now(),
                'batas_ambil'    => now()->addDays(2),
            ]);

            return ['pesan', 'Pengajuan berhasil. Ambil bukunya sebelum ' . now()->addDays(2)->format('d-m-Y H:i') . '.'];
        });

        return back()->with($hasil[0], $hasil[1]);
    }
}