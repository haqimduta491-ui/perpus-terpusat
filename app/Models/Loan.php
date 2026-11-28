<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Loan extends Model
{
    // Status peminjaman yang masih "memegang" buku (buku belum bebas).
    public const STATUS_AKTIF = ['requested', 'picked_up'];

    protected $fillable = [
        'user_id',
        'book_id',
        'status',
        'tanggal_pinjam',
        'batas_ambil',
        'tanggal_ambil',
        'tanggal_kembali',
    ];

    protected $casts = [
        'tanggal_pinjam'  => 'datetime',
        'batas_ambil'     => 'datetime',
        'tanggal_ambil'   => 'datetime',
        'tanggal_kembali' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    // Pemakaian: Loan::aktif()->get()
    public function scopeAktif($query)
    {
        return $query->whereIn('status', self::STATUS_AKTIF);
    }
}