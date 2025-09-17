<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Kontrak',
                'description' => 'Dokumen kontrak dan perjanjian hukum',
                'color' => '#0f3772',
                'icon' => 'FileContract',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Peraturan',
                'description' => 'Peraturan pemerintah dan undang-undang',
                'color' => '#0891b2',
                'icon' => 'Scale',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Putusan Pengadilan',
                'description' => 'Putusan dan yurisprudensi pengadilan',
                'color' => '#059669',
                'icon' => 'Gavel',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Template',
                'description' => 'Template dokumen hukum siap pakai',
                'color' => '#dc2626',
                'icon' => 'FileTemplate',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Panduan',
                'description' => 'Panduan dan prosedur hukum',
                'color' => '#7c3aed',
                'icon' => 'BookOpen',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
