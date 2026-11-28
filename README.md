# Katalog Perpustakaan Terpusat

Web katalog yang menyatukan data dari beberapa database perpustakaan (struktur berbeda) ke satu database pusat `perpus_pusat`.

## Cara menjalankan (lokal)
1. `composer install`
2. Salin `.env.example` ke `.env`, isi pengaturan database, lalu `php artisan key:generate`
3. `php artisan migrate`
4. Data dummy: `php artisan db:seed --class=PerpusDummySeeder` (PERINGATAN: menghapus dan membuat ulang database perpus_a/b/c)
5. `php artisan perpus:sync`
6. `php artisan serve`

## Perintah penting
- `php artisan perpus:sync`: sinkronisasi data dari perpus asal ke pusat
- `php artisan loans:cancel-expired`: batalkan peminjaman requested yang lewat batas ambil
- Scheduler: pasang cron `* * * * * php artisan schedule:run` (lokal: `php artisan schedule:work`)

## Catatan desain
- `perpus_pusat` adalah sumber kebenaran peminjaman online; database perpus asal tidak ditulis balik.
- Status tersedia = status_asal tersedia DAN tidak ada peminjaman aktif.
- Satu judul = satu eksemplar.
- Buku yang dihapus di perpus asal belum ikut terhapus di pusat (keterbatasan yang diketahui).
- Alamat dan kontak perpus adalah data dummy.

## Sebelum deploy
- Jangan jalankan `DemoAccountSeeder` dan `PerpusDummySeeder` di server.
- Buat akun admin asli dengan password kuat.
- Pastikan `APP_DEBUG=false` dan `APP_ENV=production` di `.env` server.