<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name'              => 'Animasi 2D',
                'slug'              => 'animasi-2d',
                'icon'              => '🎬',
                'short_description' => 'Animasi 2D profesional untuk presentasi, iklan, explainer video, dan kebutuhan tugas akhir.',
                'full_description'  => 'Kami menyediakan layanan animasi 2D berkualitas tinggi dengan tim yang berpengalaman.',
                'is_featured'       => true,
                'is_active'         => true,
                'sort_order'        => 1,
            ],
            [
                'name'              => 'Motion Graphics',
                'slug'              => 'motion-graphics',
                'icon'              => '✨',
                'short_description' => 'Motion graphics dinamis untuk intro video, logo animation, presentasi, dan konten media sosial.',
                'full_description'  => 'Motion graphics yang menawan untuk memukau audiens Anda.',
                'is_featured'       => true,
                'is_active'         => true,
                'sort_order'        => 2,
            ],
            [
                'name'              => 'Animasi 3D',
                'slug'              => 'animasi-3d',
                'icon'              => '🧊',
                'short_description' => 'Animasi 3D cinematic untuk visualisasi produk, arsitektur, karakter 3D, dan presentasi tugas akhir.',
                'full_description'  => 'Animasi 3D berkualitas cinema untuk kebutuhan Anda.',
                'is_featured'       => true,
                'is_active'         => true,
                'sort_order'        => 3,
            ],
            [
                'name'              => 'Website Development',
                'slug'              => 'website-development',
                'icon'              => '💻',
                'short_description' => 'Website modern, responsif, dan fungsional untuk company profile, portofolio, UMKM, hingga sistem informasi skripsi.',
                'full_description'  => 'Website profesional dengan teknologi terkini.',
                'is_featured'       => true,
                'is_active'         => true,
                'sort_order'        => 4,
            ],
        ];

        foreach ($services as $service) {
            DB::table('services')->insert(array_merge($service, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
