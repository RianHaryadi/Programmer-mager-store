<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Basic',
                'description' => 'Cocok untuk kebutuhan web sederhana. Landing page statis profesional.',
                'price' => 150000,
                'is_negotiable' => false,
                'delivery_days' => 3,
                'revisions' => 2,
                'badge_color' => 'blue',
                'is_featured' => false,
                'sort_order' => 1,
                'features' => [
                    'Landing page statis',
                    '3 halaman',
                    'Desain responsif',
                    'Tanpa CMS',
                    'File source code',
                ],
            ],
            [
                'name' => 'Standard',
                'description' => 'Web dinamis dengan Laravel. Ideal untuk web akademik dengan CMS sederhana.',
                'price' => 350000,
                'is_negotiable' => false,
                'delivery_days' => 7,
                'revisions' => 3,
                'badge_color' => 'indigo',
                'is_featured' => true,
                'sort_order' => 2,
                'features' => [
                    'Web dinamis Laravel',
                    '5 halaman',
                    'CMS sederhana',
                    'Desain responsif',
                    'Database MySQL',
                    'Hosting setup bantuan',
                ],
            ],
            [
                'name' => 'Premium',
                'description' => 'Web fullstack lengkap. Unlimited halaman, autentikasi, export data, dan setup hosting.',
                'price' => 750000,
                'is_negotiable' => false,
                'delivery_days' => 14,
                'revisions' => 5,
                'badge_color' => 'purple',
                'is_featured' => true,
                'sort_order' => 3,
                'features' => [
                    'Web fullstack Laravel',
                    'Unlimited halaman',
                    'Sistem autentikasi',
                    'Export data Excel/PDF',
                    'Dashboard admin',
                    'Hosting & domain setup',
                    'Garansi 1 bulan',
                ],
            ],
            [
                'name' => 'Custom',
                'description' => 'Sesuai kebutuhan penuh. Konsultasi gratis, harga tergantung kompleksitas proyek.',
                'price' => 0,
                'is_negotiable' => true,
                'delivery_days' => null,
                'revisions' => null,
                'badge_color' => 'orange',
                'is_featured' => false,
                'sort_order' => 4,
                'features' => [
                    'Konsultasi gratis',
                    'Fitur sesuai kebutuhan',
                    'Timeline fleksibel',
                    'Harga negosiasi',
                    'Dukungan penuh',
                ],
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
