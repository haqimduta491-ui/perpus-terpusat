<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PerpusDummySeeder extends Seeder
{
    public function run(): void
    {
        $this->buatDatabaseSumber();
        $this->isiLibraries();
    }

    // Membuat 3 database dummy dengan struktur yang SENGAJA berbeda
    private function buatDatabaseSumber(): void
    {
        foreach (['perpus_a', 'perpus_b', 'perpus_c'] as $db) {
            DB::statement("DROP DATABASE IF EXISTS {$db}");
            DB::statement("CREATE DATABASE {$db} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        }

        // ===== Perpus A: punya ISBN, status teks 'tersedia'/'dipinjam' =====
        DB::statement("CREATE TABLE perpus_a.books (
            id INT PRIMARY KEY,
            judul VARCHAR(255),
            isbn VARCHAR(20),
            penulis VARCHAR(150),
            link_ebook VARCHAR(255),
            status VARCHAR(20)
        )");
        DB::table('perpus_a.books')->insert([
            ['id' => 1, 'judul' => 'Laskar Pelangi', 'isbn' => '9789793062792', 'penulis' => 'Andrea Hirata', 'link_ebook' => 'https://contoh.com/ebook/laskar-pelangi', 'status' => 'tersedia'],
            ['id' => 2, 'judul' => 'Bumi Manusia', 'isbn' => '9789799731234', 'penulis' => 'Pramoedya Ananta Toer', 'link_ebook' => null, 'status' => 'dipinjam'],
            ['id' => 3, 'judul' => 'Negeri 5 Menara', 'isbn' => '9789792248616', 'penulis' => 'Ahmad Fuadi', 'link_ebook' => null, 'status' => 'tersedia'],
            ['id' => 4, 'judul' => 'Filosofi Teras', 'isbn' => '9786024125189', 'penulis' => 'Henry Manampiring', 'link_ebook' => 'https://contoh.com/ebook/filosofi-teras', 'status' => 'tersedia'],
        ]);

        // ===== Perpus B: punya jumlah halaman, status angka 1/0 =====
        DB::statement("CREATE TABLE perpus_b.buku (
            kode INT PRIMARY KEY,
            judul VARCHAR(255),
            penulis VARCHAR(150),
            jumlah_halaman INT,
            link_ebook VARCHAR(255),
            tersedia TINYINT
        )");
        DB::table('perpus_b.buku')->insert([
            ['kode' => 101, 'judul' => 'Laut Bercerita', 'penulis' => 'Leila S. Chudori', 'jumlah_halaman' => 379, 'link_ebook' => null, 'tersedia' => 1],
            ['kode' => 102, 'judul' => 'Cantik Itu Luka', 'penulis' => 'Eka Kurniawan', 'jumlah_halaman' => 520, 'link_ebook' => 'https://contoh.com/ebook/cantik-itu-luka', 'tersedia' => 0],
            ['kode' => 103, 'judul' => 'Atomic Habits', 'penulis' => 'James Clear', 'jumlah_halaman' => 320, 'link_ebook' => 'https://contoh.com/ebook/atomic-habits', 'tersedia' => 1],
            ['kode' => 104, 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'jumlah_halaman' => 529, 'link_ebook' => null, 'tersedia' => 1],
        ]);

        // ===== Perpus C: punya tahun terbit, kolom berbahasa Inggris =====
        DB::statement("CREATE TABLE perpus_c.catalog (
            book_id VARCHAR(20) PRIMARY KEY,
            title VARCHAR(255),
            author VARCHAR(150),
            year_published INT,
            ebook_url VARCHAR(255),
            availability VARCHAR(20)
        )");
        DB::table('perpus_c.catalog')->insert([
            ['book_id' => 'C-001', 'title' => 'Pulang', 'author' => 'Tere Liye', 'year_published' => 2015, 'ebook_url' => null, 'availability' => 'available'],
            ['book_id' => 'C-002', 'title' => 'Sapiens', 'author' => 'Yuval Noah Harari', 'year_published' => 2011, 'ebook_url' => 'https://contoh.com/ebook/sapiens', 'availability' => 'borrowed'],
            ['book_id' => 'C-003', 'title' => 'Bumi', 'author' => 'Tere Liye', 'year_published' => 2014, 'ebook_url' => null, 'availability' => 'available'],
        ]);
    }

    // Data perpus di database pusat (alamat DUMMY, silakan ganti)
    private function isiLibraries(): void
    {
        $perpus = [
            ['kode' => 'A', 'nama' => 'Perpustakaan A', 'alamat' => 'Jl. Melati No. 10', 'kota' => 'Gombong, Kebumen', 'telepon' => '0287-000001', 'jam_buka' => 'Senin-Jumat 08.00-16.00'],
            ['kode' => 'B', 'nama' => 'Perpustakaan B', 'alamat' => 'Jl. Mawar No. 25', 'kota' => 'Kebumen', 'telepon' => '0287-000002', 'jam_buka' => 'Senin-Sabtu 09.00-15.00'],
            ['kode' => 'C', 'nama' => 'Perpustakaan C', 'alamat' => 'Jl. Kenanga No. 7', 'kota' => 'Purworejo', 'telepon' => '0275-000003', 'jam_buka' => 'Senin-Jumat 08.00-14.00'],
        ];

        foreach ($perpus as $row) {
            DB::table('libraries')->updateOrInsert(['kode' => $row['kode']], $row);
        }
    }
}