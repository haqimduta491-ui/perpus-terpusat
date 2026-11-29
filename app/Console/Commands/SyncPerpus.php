<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

class SyncPerpus extends Command
{
    protected $signature = 'perpus:sync';

    protected $description = 'Sinkronkan data buku dari perpus A, B, dan C ke database pusat';

    public function handle(): int
    {
        $now = now();
        $adaGagal = false;

        // Cara membaca tiap perpus dan menyeragamkannya ke format pusat
        $sumber = [
            'A' => [
                'tabel' => 'perpus_a.books',
                'map' => fn ($r) => [
                    'source_book_id' => (string) $r->id,
                    'judul' => $r->judul,
                    'penulis' => $r->penulis,
                    'link_ebook' => $r->link_ebook,
                    'status_asal' => $r->status === 'tersedia' ? 'tersedia' : 'dipinjam',
                    'isbn' => $r->isbn,
                    'jumlah_halaman' => null,
                    'tahun_terbit' => null,
                ],
            ],
            'B' => [
                'tabel' => 'perpus_b.buku',
                'map' => fn ($r) => [
                    'source_book_id' => (string) $r->kode,
                    'judul' => $r->judul,
                    'penulis' => $r->penulis,
                    'link_ebook' => $r->link_ebook,
                    'status_asal' => (int) $r->tersedia === 1 ? 'tersedia' : 'dipinjam',
                    'isbn' => null,
                    'jumlah_halaman' => $r->jumlah_halaman,
                    'tahun_terbit' => null,
                ],
            ],
            'C' => [
                'tabel' => 'perpus_c.catalog',
                'map' => fn ($r) => [
                    'source_book_id' => (string) $r->book_id,
                    'judul' => $r->title,
                    'penulis' => $r->author,
                    'link_ebook' => $r->ebook_url,
                    'status_asal' => $r->availability === 'available' ? 'tersedia' : 'dipinjam',
                    'isbn' => null,
                    'jumlah_halaman' => null,
                    'tahun_terbit' => $r->year_published,
                ],
            ],
        ];

        foreach ($sumber as $kode => $cfg) {
            $libraryId = DB::table('libraries')->where('kode', $kode)->value('id');

            if (! $libraryId) {
                $this->error("Perpus {$kode} belum ada di tabel libraries. Isi dulu tabel libraries.");
                return self::FAILURE;
            }

            // Pengaman: kalau perpus gagal dibaca, lewati. Jangan menonaktifkan bukunya.
            try {
                $data = DB::table($cfg['tabel'])->get();
            } catch (Throwable $e) {
                $this->error("Perpus {$kode} GAGAL dibaca, dilewati: " . $e->getMessage());
                $adaGagal = true;
                continue;
            }

            $rows = $data->map(function ($r) use ($cfg, $libraryId, $now) {
                return $cfg['map']($r) + [
                    'library_id' => $libraryId,
                    'synced_at' => $now,
                    'aktif' => true,
                ];
            })->all();

            if (count($rows) === 0) {
                $this->warn("Perpus {$kode}: tabel sumber kosong. Tidak ada yang diubah (pengaman).");
                continue;
            }

            DB::transaction(function () use ($rows, $libraryId, $kode, &$nonaktif) {
                DB::table('books')->upsert(
                    $rows,
                    ['library_id', 'source_book_id'], // kunci unik (uq_sumber)
                    ['judul', 'penulis', 'link_ebook', 'status_asal', 'isbn', 'jumlah_halaman', 'tahun_terbit', 'synced_at', 'aktif']
                );

                // Buku yang tidak ada lagi di sumber dinonaktifkan, bukan dihapus (riwayat loans tetap utuh).
                $nonaktif = DB::table('books')
                    ->where('library_id', $libraryId)
                    ->where('aktif', true)
                    ->whereNotIn('source_book_id', array_column($rows, 'source_book_id'))
                    ->update(['aktif' => false]);
            });

            $this->info("Perpus {$kode}: " . count($rows) . " buku disinkronkan, {$nonaktif} dinonaktifkan");
        }

        return $adaGagal ? self::FAILURE : self::SUCCESS;
    }
}