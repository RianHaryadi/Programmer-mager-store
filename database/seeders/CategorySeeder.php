<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Template Skripsi', 'icon' => '📄', 'description' => 'Template Word untuk penulisan skripsi S1'],
            ['name' => 'Template Tesis', 'icon' => '📘', 'description' => 'Template Word untuk penulisan tesis S2'],
            ['name' => 'Template Disertasi', 'icon' => '📗', 'description' => 'Template Word untuk penulisan disertasi S3'],
            ['name' => 'Template Jurnal Ilmiah', 'icon' => '📰', 'description' => 'Template jurnal nasional dan internasional'],
            ['name' => 'Template Proposal', 'icon' => '📝', 'description' => 'Template proposal penelitian dan PKM'],
            ['name' => 'Template Laporan PKL', 'icon' => '🏢', 'description' => 'Template laporan PKL dan magang'],
            ['name' => 'Template Presentasi', 'icon' => '🎯', 'description' => 'Template PPT sidang dan seminar'],
            ['name' => 'Template Poster Ilmiah', 'icon' => '🖼️', 'description' => 'Template poster untuk konferensi dan seminar'],
            ['name' => 'Web Profil Penelitian', 'icon' => '🌐', 'description' => 'Template web profil penelitian'],
            ['name' => 'Dashboard Visualisasi', 'icon' => '📊', 'description' => 'Template dashboard data dan visualisasi'],
        ];

        foreach ($categories as $i => $cat) {
            Category::create(array_merge($cat, ['sort_order' => $i + 1, 'is_active' => true]));
        }
    }
}
