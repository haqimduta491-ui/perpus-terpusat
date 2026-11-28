<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminLoanController
{
    public function index(Request $request)
    {
        $user = $request->user();

        $loans = Loan::with(['user', 'book.library'])
            ->aktif()
            ->when($user->role === 'admin_perpus', function ($query) use ($user) {
                $query->whereHas('book', fn ($b) => $b->where('library_id', $user->library_id));
            })
            ->orderBy('tanggal_pinjam')
            ->get();

        return view('admin.loans', compact('loans'));
    }

    public function ambil(Request $request, Loan $loan)
    {
        return $this->ubahStatus($request, $loan, 'requested', 'picked_up', 'tanggal_ambil', 'Peminjaman dikonfirmasi: buku sudah diambil.');
    }

    public function kembali(Request $request, Loan $loan)
    {
        return $this->ubahStatus($request, $loan, 'picked_up', 'returned', 'tanggal_kembali', 'Pengembalian dikonfirmasi: buku sudah kembali.');
    }

    public function batal(Request $request, Loan $loan)
    {
        return $this->ubahStatus($request, $loan, 'requested', 'cancelled', null, 'Pengajuan dibatalkan.');
    }

    private function ubahStatus(Request $request, Loan $loan, string $dari, string $ke, ?string $kolomTanggal, string $pesan)
    {
        $this->pastikanBolehKelola($request, $loan);

        $hasil = DB::transaction(function () use ($loan, $dari, $ke, $kolomTanggal, $pesan) {
            // Kunci baris peminjaman supaya dua klik bersamaan tidak saling menimpa.
            $data = Loan::whereKey($loan->id)->lockForUpdate()->first();

            if ($data->status !== $dari) {
                return ['galat', 'Status peminjaman sudah berubah. Muat ulang halaman.'];
            }

            $data->status = $ke;
            if ($kolomTanggal) {
                $data->{$kolomTanggal} = now();
            }
            $data->save();

            return ['pesan', $pesan];
        });

        return back()->with($hasil[0], $hasil[1]);
    }

    private function pastikanBolehKelola(Request $request, Loan $loan): void
    {
        $user = $request->user();

        if ($user->role === 'admin_perpus' && $loan->book->library_id !== $user->library_id) {
            abort(403, 'Peminjaman ini bukan milik perpustakaan Anda.');
        }
    }
}