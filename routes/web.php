<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\AdminLoanController;

Route::get('/', [BookController::class, 'index']);
use App\Http\Controllers\AuthController;
Route::middleware('guest')->group(function () {
   Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::post('/books/{book}/pinjam', [LoanController::class, 'store'])
    ->middleware(['auth', 'role:user'])
    ->name('loans.store');

    Route::middleware(['auth', 'role:admin_perpus,admin_pusat'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/peminjaman', [AdminLoanController::class, 'index'])->name('loans.index');
        Route::post('/peminjaman/{loan}/ambil', [AdminLoanController::class, 'ambil'])->name('loans.ambil');
        Route::post('/peminjaman/{loan}/kembali', [AdminLoanController::class, 'kembali'])->name('loans.kembali');
        Route::post('/peminjaman/{loan}/batal', [AdminLoanController::class, 'batal'])->name('loans.batal');
    });
    Route::get('/daftar', [\App\Http\Controllers\RegisterController::class, 'show'])
    ->middleware('guest')
    ->name('register');

Route::post('/daftar', [\App\Http\Controllers\RegisterController::class, 'store'])
    ->middleware(['guest', 'throttle:10,1']);

    Route::get('/peminjaman-saya', [\App\Http\Controllers\MyLoanController::class, 'index'])
    ->middleware(['auth', 'role:user'])
    ->name('my.loans');
