<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\Request;

class BookController
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $books = Book::with([
                'library',
                // Hanya peminjaman aktif yang dimuat.
                'loans' => fn ($query) => $query->whereIn('status', Loan::STATUS_AKTIF),
            ])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('judul', 'like', "%{$q}%")
                      ->orWhere('penulis', 'like', "%{$q}%");
                });
            })
            ->orderBy('judul')
            ->get();

        return view('books.index', compact('books', 'q'));
    }
}