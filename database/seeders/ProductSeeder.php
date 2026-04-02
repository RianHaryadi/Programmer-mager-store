<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');
        $customer = User::where('role', 'customer')->first();

        $products = [
            [
                'category' => 'Template Skripsi',
                'name' => 'Template Skripsi APA Style 7th Edition',
                'price' => 25000,
                'short_description' => 'Template skripsi siap pakai format APA 7th Edition dengan daftar isi otomatis.',
                'description' => 'Template Word untuk skripsi lengkap dengan format APA 7th Edition. Sudah dilengkapi daftar isi otomatis, halaman judul, lembar pengesahan, abstrak, dan format referensi.',
                'is_featured' => true,
                'included_files' => ['Word (.docx)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Skripsi',
                'name' => 'Template Skripsi IEEE Format',
                'price' => 25000,
                'short_description' => 'Template skripsi teknik dengan format IEEE sesuai standar universitas teknik.',
                'description' => 'Template Word untuk skripsi jurusan teknik dengan format IEEE. Dilengkapi template tabel, gambar, dan referensi IEEE.',
                'is_featured' => false,
                'included_files' => ['Word (.docx)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Tesis',
                'name' => 'Template Tesis S2 Lengkap',
                'price' => 45000,
                'short_description' => 'Template tesis S2 profesional dengan format APA dan Chicago Style.',
                'description' => 'Template Word tesis S2 dengan format yang sesuai standar DIKTI. Termasuk halaman persetujuan, abstrak Bahasa Indonesia dan Inggris, daftar tabel, daftar gambar.',
                'is_featured' => true,
                'included_files' => ['Word (.docx)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Jurnal Ilmiah',
                'name' => 'Template Jurnal Nasional Terakreditasi',
                'price' => 35000,
                'short_description' => 'Template artikel jurnal nasional siap submit ke Sinta 1-6.',
                'description' => 'Template Word dan LaTeX untuk artikel jurnal nasional yang dapat langsung digunakan untuk submit ke berbagai jurnal Sinta. Tersedia dalam 2 kolom dan 1 kolom.',
                'is_featured' => true,
                'included_files' => ['Word (.docx)', 'LaTeX (.tex)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Presentasi',
                'name' => 'Template PPT Sidang Skripsi Profesional',
                'price' => 30000,
                'short_description' => 'Template PowerPoint sidang skripsi/tesis yang elegan dan profesional.',
                'description' => 'Template PPT modern dengan 30+ slide siap pakai untuk sidang skripsi dan tesis. Termasuk slide pembuka, latar belakang, metodologi, hasil, dan penutup.',
                'is_featured' => true,
                'included_files' => ['PowerPoint (.pptx)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Proposal',
                'name' => 'Template Proposal Penelitian PKM',
                'price' => 20000,
                'short_description' => 'Template proposal PKM (PKM-RE, PKM-K, PKM-PM) sesuai panduan Dikti.',
                'description' => 'Template Word untuk proposal PKM sesuai panduan terbaru dari Dikti. Tersedia untuk PKM-RE, PKM-K, PKM-PM, dan PKM-KC.',
                'is_featured' => false,
                'included_files' => ['Word (.docx)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Laporan PKL',
                'name' => 'Template Laporan Magang Kerja',
                'price' => 20000,
                'short_description' => 'Template laporan magang/PKL yang lengkap dan profesional.',
                'description' => 'Template Word laporan PKL/magang dengan format yang rapi. Sudah tersedia cover, lembar pengesahan, kata pengantar, daftar isi, dan format isi laporan.',
                'is_featured' => false,
                'included_files' => ['Word (.docx)', 'PDF Preview'],
            ],
            [
                'category' => 'Template Poster Ilmiah',
                'name' => 'Template Poster Seminar A1 Modern',
                'price' => 35000,
                'short_description' => 'Template poster ilmiah A1 ukuran penuh dengan desain modern dan akademis.',
                'description' => 'Template Canva dan PowerPoint untuk poster ilmiah ukuran A1. Tersedia dalam desain modern dengan berbagai pilihan warna tema.',
                'is_featured' => false,
                'included_files' => ['PowerPoint (.pptx)', 'Canva Link', 'PDF Preview'],
            ],
        ];

        foreach ($products as $data) {
            $categoryId = $categories[$data['category']] ?? Category::first()->id;
            $product = Product::create([
                'category_id' => $categoryId,
                'name' => $data['name'],
                'short_description' => $data['short_description'],
                'description' => $data['description'],
                'price' => $data['price'],
                'is_active' => true,
                'is_featured' => $data['is_featured'],
                'included_files' => $data['included_files'],
                'download_limit' => 3,
                'average_rating' => round(rand(40, 50) / 10, 1),
                'review_count' => rand(3, 25),
                'total_sales' => rand(5, 80),
            ]);

            // Add sample review
            if ($customer) {
                Review::create([
                    'user_id' => $customer->id,
                    'product_id' => $product->id,
                    'rating' => 5,
                    'comment' => 'Template sangat membantu dan formatnya sudah sesuai standar kampus. Terima kasih!',
                    'is_approved' => true,
                ]);
            }
        }
    }
}
