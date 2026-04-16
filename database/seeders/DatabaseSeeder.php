<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Order matters: seed reference data first, then demo transactions, then logs.
        $this->call($this->referenceSeeders());
        $this->call($this->demoSeeders());
        $this->call($this->auditSeeders());
    }

    /**
     * Seed data dasar yang jadi acuan relasi.
     *
     * @return array<class-string>
     */
    protected function referenceSeeders(): array
    {
        return [
            UserSeeder::class,
            CategorySeeder::class,
            ToolSeeder::class,
        ];
    }

    /**
     * Seed data transaksi demo untuk tampilan awal aplikasi.
     *
     * @return array<class-string>
     */
    protected function demoSeeders(): array
    {
        return [
            BorrowingSeeder::class,
        ];
    }

    /**
     * Seed data aktivitas/log setelah semua data utama tersedia.
     *
     * @return array<class-string>
     */
    protected function auditSeeders(): array
    {
        return [
            ActivityLogSeeder::class,
        ];
    }
}
