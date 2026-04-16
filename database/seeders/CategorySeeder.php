<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'Elektrikal',
            'Pertukangan',
            'Safety',
            'Material Kerja',
            'Alat Ukur',
        ])->each(fn (string $name) => Category::updateOrCreate(['name' => $name], ['name' => $name]));
    }
}
