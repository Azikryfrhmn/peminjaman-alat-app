<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tool;
use Illuminate\Database\Seeder;

class ToolSeeder extends Seeder
{
    public function run(): void
    {
        $allowedToolNames = collect([
            'Meteran Laser',
            'Mata Bor Beton',
            'Bor Listrik',
            'Gerinda Tangan',
            'Palang Cangkul',
            'Cangkul',
            'Sekop',
            'Palu Besi',
            'Palu Karet',
            'Obeng Set',
            'Tang Kombinasi',
            'Tang Potong',
            'Kunci Inggris',
            'Kunci Pas Set',
            'Gergaji Tangan',
            'Waterpass',
            'Siku Tukang',
            'Tali Bangunan',
            'Helmet Safety',
            'Sarung Tangan Safety',
        ]);

        Tool::whereNotIn('name', $allowedToolNames->all())->delete();

        $tools = [
            ['name' => 'Meteran Laser', 'category' => 'Alat Ukur', 'stock' => 6, 'description' => 'Alat ukur jarak untuk pekerjaan konstruksi dan renovasi.'],
            ['name' => 'Mata Bor Beton', 'category' => 'Material Kerja', 'stock' => 20, 'description' => 'Mata bor untuk pengeboran dinding dan beton.'],
            ['name' => 'Bor Listrik', 'category' => 'Elektrikal', 'stock' => 5, 'description' => 'Bor listrik untuk pekerjaan pemasangan dan perakitan.'],
            ['name' => 'Gerinda Tangan', 'category' => 'Elektrikal', 'stock' => 4, 'description' => 'Alat potong dan amplas untuk pekerjaan bangunan.'],
            ['name' => 'Palang Cangkul', 'category' => 'Pertukangan', 'stock' => 8, 'description' => 'Alat bantu untuk pekerjaan tanah dan kebun.'],
            ['name' => 'Cangkul', 'category' => 'Pertukangan', 'stock' => 10, 'description' => 'Alat gali dan aduk material bangunan.'],
            ['name' => 'Sekop', 'category' => 'Pertukangan', 'stock' => 12, 'description' => 'Sekop untuk memindahkan pasir, semen, dan tanah.'],
            ['name' => 'Palu Besi', 'category' => 'Pertukangan', 'stock' => 15, 'description' => 'Palu untuk pekerjaan konstruksi ringan dan perbaikan.'],
            ['name' => 'Palu Karet', 'category' => 'Pertukangan', 'stock' => 7, 'description' => 'Palu karet untuk pemasangan material tanpa merusak permukaan.'],
            ['name' => 'Obeng Set', 'category' => 'Elektrikal', 'stock' => 10, 'description' => 'Set obeng untuk instalasi dan perbaikan.'],
            ['name' => 'Tang Kombinasi', 'category' => 'Elektrikal', 'stock' => 10, 'description' => 'Tang serbaguna untuk pekerjaan pemasangan.'],
            ['name' => 'Tang Potong', 'category' => 'Elektrikal', 'stock' => 8, 'description' => 'Tang untuk memotong kabel atau kawat.'],
            ['name' => 'Kunci Inggris', 'category' => 'Pertukangan', 'stock' => 9, 'description' => 'Kunci serbaguna untuk mur dan baut.'],
            ['name' => 'Kunci Pas Set', 'category' => 'Pertukangan', 'stock' => 8, 'description' => 'Set kunci pas untuk pemasangan baut dan mur.'],
            ['name' => 'Gergaji Tangan', 'category' => 'Pertukangan', 'stock' => 6, 'description' => 'Gergaji untuk memotong kayu atau material ringan.'],
            ['name' => 'Waterpass', 'category' => 'Alat Ukur', 'stock' => 7, 'description' => 'Alat untuk memastikan permukaan rata dan lurus.'],
            ['name' => 'Siku Tukang', 'category' => 'Alat Ukur', 'stock' => 12, 'description' => 'Alat bantu mengukur sudut tegak lurus.'],
            ['name' => 'Tali Bangunan', 'category' => 'Material Kerja', 'stock' => 20, 'description' => 'Tali penanda untuk pekerjaan bangunan dan ukur.'],
            ['name' => 'Helmet Safety', 'category' => 'Safety', 'stock' => 18, 'description' => 'Pelindung kepala untuk area kerja bangunan.'],
            ['name' => 'Sarung Tangan Safety', 'category' => 'Safety', 'stock' => 24, 'description' => 'Pelindung tangan untuk pekerjaan lapangan.'],
        ];

        collect($tools)->each(function (array $tool) {
            $categoryId = Category::where('name', $tool['category'])->value('id');

            Tool::updateOrCreate(
                ['name' => $tool['name']],
                [
                    'category_id' => $categoryId,
                    'stock' => $tool['stock'],
                    'description' => $tool['description'],
                ]
            );
        });
    }
}
