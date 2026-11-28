<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Book extends Model
{
    public $timestamps = false;

    public function library(): BelongsTo
    {
        return $this->belongsTo(Library::class);
    }
        public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}