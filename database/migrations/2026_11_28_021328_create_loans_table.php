<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('book_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('requested');
            $table->dateTime('tanggal_pinjam');
            $table->dateTime('batas_ambil')->nullable();
            $table->dateTime('tanggal_ambil')->nullable();
            $table->dateTime('tanggal_kembali')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index(['book_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};