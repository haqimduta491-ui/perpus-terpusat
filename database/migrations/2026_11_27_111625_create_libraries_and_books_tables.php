<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('libraries', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10)->unique();
            $table->string('nama', 100);
            $table->string('alamat')->nullable();
            $table->string('kota', 100)->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('jam_buka', 100)->nullable();
        });

        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('library_id')->constrained('libraries');
            $table->string('source_book_id', 50);
            $table->string('judul');
            $table->string('penulis', 150)->nullable();
            $table->string('link_ebook')->nullable();
            $table->enum('status_asal', ['tersedia', 'dipinjam']);
            $table->string('isbn', 20)->nullable();
            $table->unsignedInteger('jumlah_halaman')->nullable();
            $table->unsignedSmallInteger('tahun_terbit')->nullable();
            $table->dateTime('synced_at');

            $table->unique(['library_id', 'source_book_id'], 'uq_sumber');
            $table->index('judul');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
        Schema::dropIfExists('libraries');
    }
};