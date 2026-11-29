<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;

class MyLoanController
{
    public function index(Request $request)
    {
        $loans = Loan::with('book.library')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        return view('my-loans', compact('loans'));
    }
}