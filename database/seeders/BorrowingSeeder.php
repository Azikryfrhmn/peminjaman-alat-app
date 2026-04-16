<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use App\Models\Tool;
use App\Models\User;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'peminjam1@gmail.com')->first();
        if (! $user) {
            return;
        }

        $bor = Tool::where('name', 'Bor Listrik')->first();
        $meteran = Tool::where('name', 'Meteran Laser')->first();
        $helmet = Tool::where('name', 'Helmet Safety')->first();

        if ($meteran) {
            Borrowing::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'tool_id' => $meteran->id,
                    'status' => Borrowing::STATUS_MENUNGGU,
                ],
                [
                    'tanggal_pengajuan' => now()->subDays(2),
                    'tanggal_pinjam' => now()->addDay()->toDateString(),
                    'tanggal_kembali' => now()->addDays(4)->toDateString(),
                ]
            );
        }

        if ($bor) {
            $existingBorrowing = Borrowing::where('user_id', $user->id)
                ->where('tool_id', $bor->id)
                ->where('status', Borrowing::STATUS_DIPINJAM)
                ->first();

            if (! $existingBorrowing && $bor->stock > 0) {
                $bor->decrement('stock');
            }

            Borrowing::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'tool_id' => $bor->id,
                    'status' => Borrowing::STATUS_DIPINJAM,
                ],
                [
                    'tanggal_pengajuan' => now()->subDays(5),
                    'tanggal_disetujui' => now()->subDays(4),
                    'tanggal_pinjam' => now()->subDays(4)->toDateString(),
                    'tanggal_kembali' => now()->addDays(2)->toDateString(),
                ]
            );
        }

        if ($helmet) {
            Borrowing::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'tool_id' => $helmet->id,
                    'status' => Borrowing::STATUS_DITOLAK,
                ],
                [
                    'tanggal_pengajuan' => now()->subDays(7),
                    'tanggal_ditolak' => now()->subDays(7),
                    'alasan_ditolak' => 'Alat sedang dipakai untuk pekerjaan bangunan lain.',
                    'tanggal_pinjam' => now()->subDays(3)->toDateString(),
                    'tanggal_kembali' => now()->addDays(1)->toDateString(),
                ]
            );
        }
    }
}
