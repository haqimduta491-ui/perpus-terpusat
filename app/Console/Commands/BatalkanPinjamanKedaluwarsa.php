<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BatalkanPinjamanKedaluwarsa extends Command
{
    protected $signature = 'loans:cancel-expired';

    protected $description = 'Batalkan peminjaman berstatus requested yang melewati batas ambil';

    public function handle(): int
    {
        $ids = Loan::where('status', 'requested')
            ->where('batas_ambil', '<', now())
            ->pluck('id');

        $dibatalkan = 0;

        foreach ($ids as $id) {
            DB::transaction(function () use ($id, &$dibatalkan) {
                $loan = Loan::whereKey($id)->lockForUpdate()->first();

                if ($loan && $loan->status === 'requested' && $loan->batas_ambil < now()) {
                    $loan->status = 'cancelled';
                    $loan->save();
                    $dibatalkan++;
                }
            });
        }

        $this->info("Peminjaman kedaluwarsa dibatalkan: {$dibatalkan}");

        return self::SUCCESS;
    }
}