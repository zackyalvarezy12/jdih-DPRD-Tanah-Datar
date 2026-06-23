<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // database/seeders/CategorySeeder.php
    public function run(): void
    {
        $categories = [
            // ── Pusat ──────────────────────────────────────────────
            ['name' => 'Peraturan Pusat',           'group' => 'pusat',    'document_type' => 'peraturan', 'color' => '#1B4F8A'],
            ['name' => 'Peraturan Provinsi',         'group' => 'provinsi', 'document_type' => 'peraturan', 'color' => '#185FA5'],
            ['name' => 'Undang-Undang',              'group' => 'pusat',    'document_type' => 'peraturan', 'color' => '#0C447C'],
            ['name' => 'Peraturan Pemerintah',       'group' => 'pusat',    'document_type' => 'peraturan', 'color' => '#378ADD'],
            ['name' => 'Peraturan Presiden',         'group' => 'pusat',    'document_type' => 'peraturan', 'color' => '#85B7EB'],
            ['name' => 'Peraturan Menteri',          'group' => 'pusat',    'document_type' => 'peraturan', 'color' => '#B5D4F4'],
            ['name' => 'Peraturan Lembaga Pusat',    'group' => 'pusat',    'document_type' => 'peraturan', 'color' => '#E6F1FB'],

            // ── Daerah ─────────────────────────────────────────────
            ['name' => 'Peraturan Daerah',           'group' => 'daerah',   'document_type' => 'peraturan', 'color' => '#0F6E56'],
            ['name' => 'Rancangan Peraturan Daerah', 'group' => 'daerah',   'document_type' => 'peraturan', 'color' => '#1D9E75'],
            ['name' => 'Peraturan Walikota',         'group' => 'daerah',   'document_type' => 'peraturan', 'color' => '#5DCAA5'],
            ['name' => 'Keputusan Walikota',         'group' => 'daerah',   'document_type' => 'peraturan', 'color' => '#9FE1CB'],

            // ── DPRD ───────────────────────────────────────────────
            ['name' => 'Peraturan DPRD',             'group' => 'dewan',    'document_type' => 'peraturan', 'color' => '#3C3489'],
            ['name' => 'Keputusan DPRD',             'group' => 'dewan',    'document_type' => 'peraturan', 'color' => '#534AB7'],
            ['name' => 'Keputusan Pimpinan DPRD',    'group' => 'dewan',    'document_type' => 'peraturan', 'color' => '#7F77DD'],
            ['name' => 'Keputusan Sekretaris DPRD',  'group' => 'dewan',    'document_type' => 'peraturan', 'color' => '#AFA9EC'],
            ['name' => 'Naskah Akademik',            'group' => 'dewan',    'document_type' => 'peraturan', 'color' => '#CECBF6'],
            ['name' => 'Risalah Rapat',              'group' => 'dewan',    'document_type' => 'peraturan', 'color' => '#EEEDFE'],

            // ── Referensi ──────────────────────────────────────────
            ['name' => 'Buku Hukum',                 'group' => 'lainnya',  'document_type' => 'monografi', 'color' => '#854F0B'],
        ];

        foreach ($categories as $i => $cat) {
            Category::updateOrCreate(
                ['name' => $cat['name']],
                [...$cat, 'sort_order' => $i + 1]
            );
        }
    }
}
