<?php

namespace Database\Seeders;

use App\Models\Library;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoAccountSeeder extends Seeder
{
    // HANYA UNTUK DEMO LOKAL. Jangan pakai password ini di server sungguhan.
    private const DEMO_PASSWORD = 'demo12345';

    public function run(): void
    {
        // Perpus A diasumsikan perpus pertama yang dibuat oleh PerpusDummySeeder.
        $perpusA = Library::orderBy('id')->first();

        if (! $perpusA) {
            $this->command->error('Tabel libraries kosong. Jalankan PerpusDummySeeder dulu.');
            return;
        }

        $akun = [
            [
                'name'       => 'Admin Pusat (DEMO)',
                'email'      => 'adminpusat@demo.test',
                'role'       => 'admin_pusat',
                'library_id' => null,
            ],
            [
                'name'       => 'Admin Perpus A (DEMO)',
                'email'      => 'adminperpusa@demo.test',
                'role'       => 'admin_perpus',
                'library_id' => $perpusA->id,
            ],
            [
                'name'       => 'User Biasa (DEMO)',
                'email'      => 'user@demo.test',
                'role'       => 'user',
                'library_id' => null,
            ],
        ];

        foreach ($akun as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);

            $user->forceFill([
                'name'       => $data['name'],
                'role'       => $data['role'],
                'library_id' => $data['library_id'],
                'password'   => Hash::make(self::DEMO_PASSWORD),
            ])->save();
        }

        $this->command->info('Akun demo siap. Admin perpus A terhubung ke: ' . $perpusA->nama);
        $this->command->table(
            ['Email', 'Role', 'library_id'],
            collect($akun)->map(fn ($a) => [$a['email'], $a['role'], $a['library_id'] ?? '-'])->all()
        );
    }
}