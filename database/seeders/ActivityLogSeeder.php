<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivityLogSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@gmail.com')->first();
        $petugas = User::where('email', 'petugas1@gmail.com')->first();
        $user = User::where('email', 'peminjam1@gmail.com')->first();

        if ($admin) {
            ActivityLog::updateOrCreate(['user_id' => $admin->id, 'aktivitas' => 'Seed data: admin dibuat']);
        }

        if ($petugas) {
            ActivityLog::updateOrCreate(['user_id' => $petugas->id, 'aktivitas' => 'Seed data: petugas dibuat']);
            ActivityLog::updateOrCreate(['user_id' => $petugas->id, 'aktivitas' => 'Seed data: contoh peminjaman diproses']);
            ActivityLog::updateOrCreate(['user_id' => $petugas->id, 'aktivitas' => 'Seed data: contoh peminjaman ditolak']);
        }

        if ($user) {
            ActivityLog::updateOrCreate(['user_id' => $user->id, 'aktivitas' => 'Seed data: user dibuat']);
            ActivityLog::updateOrCreate(['user_id' => $user->id, 'aktivitas' => 'Seed data: contoh pengajuan peminjaman alat']);
        }
    }
}
