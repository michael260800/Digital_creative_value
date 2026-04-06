<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            // Animasi 2D Packages
            [
                'service_id'  => 1,
                'name'        => 'Basic',
                'price'       => 299000,
                'price_label' => 'Rp 299.000',
                'duration'    => '3–5 hari kerja',
                'features'    => json_encode(['Durasi 15–30 detik', 'Revisi 2x', 'Karakter sederhana', 'Musik bebas royalti', 'Format MP4 HD']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'service_id'  => 1,
                'name'        => 'Standard',
                'price'       => 599000,
                'price_label' => 'Rp 599.000',
                'duration'    => '5–7 hari kerja',
                'features'    => json_encode(['Durasi 30–60 detik', 'Revisi 3x', 'Karakter custom', 'Voiceover tersedia', 'Musik + SFX', 'Format MP4 Full HD']),
                'is_popular'  => true,
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'service_id'  => 1,
                'name'        => 'Premium',
                'price'       => 1200000,
                'price_label' => 'Rp 1.200.000',
                'duration'    => '7–14 hari kerja',
                'features'    => json_encode(['Durasi 60–120 detik', 'Revisi unlimited', 'Multi-karakter', 'Voiceover profesional', 'Musik original', 'Format MP4 + source file']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 3,
            ],
            // Motion Graphics Packages
            [
                'service_id'  => 2,
                'name'        => 'Basic',
                'price'       => 199000,
                'price_label' => 'Rp 199.000',
                'duration'    => '2–3 hari kerja',
                'features'    => json_encode(['Logo animation / intro', 'Durasi 10–15 detik', 'Revisi 2x', 'Format MP4 HD']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'service_id'  => 2,
                'name'        => 'Standard',
                'price'       => 499000,
                'price_label' => 'Rp 499.000',
                'duration'    => '3–5 hari kerja',
                'features'    => json_encode(['Konten sosmed / iklan', 'Durasi 15–45 detik', 'Revisi 3x', 'Teks animasi', 'Format MP4 Full HD']),
                'is_popular'  => true,
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'service_id'  => 2,
                'name'        => 'Premium',
                'price'       => 999000,
                'price_label' => 'Rp 999.000',
                'duration'    => '5–10 hari kerja',
                'features'    => json_encode(['Explainer / company profile', 'Durasi 60–90 detik', 'Revisi unlimited', 'Transisi dinamis', 'Source file After Effects']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 3,
            ],
            // Animasi 3D Packages
            [
                'service_id'  => 3,
                'name'        => 'Basic',
                'price'       => 799000,
                'price_label' => 'Rp 799.000',
                'duration'    => '5–7 hari kerja',
                'features'    => json_encode(['Objek 3D sederhana', 'Durasi 15–30 detik', 'Revisi 2x', 'Lighting standar', 'Format MP4 HD']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'service_id'  => 3,
                'name'        => 'Standard',
                'price'       => 1500000,
                'price_label' => 'Rp 1.500.000',
                'duration'    => '7–14 hari kerja',
                'features'    => json_encode(['Model 3D custom', 'Durasi 30–60 detik', 'Revisi 3x', 'Texturing + lighting pro', 'Format MP4 Full HD']),
                'is_popular'  => true,
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'service_id'  => 3,
                'name'        => 'Premium',
                'price'       => 3000000,
                'price_label' => 'Rp 3.000.000',
                'duration'    => '14–21 hari kerja',
                'features'    => json_encode(['Scene kompleks / karakter', 'Durasi 60–120 detik', 'Revisi unlimited', 'Rendering cinematic', 'Source file Blender/Maya']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 3,
            ],
            // Website Development Packages
            [
                'service_id'  => 4,
                'name'        => 'Landing Page',
                'price'       => 599000,
                'price_label' => 'Rp 599.000',
                'duration'    => '3–5 hari kerja',
                'features'    => json_encode(['1 halaman landing page', 'Mobile responsive', 'Revisi 3x', 'Form kontak', 'Hosting & domain 1 tahun']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 1,
            ],
            [
                'service_id'  => 4,
                'name'        => 'Company Profile',
                'price'       => 1500000,
                'price_label' => 'Rp 1.500.000',
                'duration'    => '7–10 hari kerja',
                'features'    => json_encode(['5–8 halaman', 'CMS sederhana', 'Revisi 5x', 'SEO dasar', 'Hosting & domain 1 tahun', 'WhatsApp integration']),
                'is_popular'  => true,
                'is_active'   => true,
                'sort_order'  => 2,
            ],
            [
                'service_id'  => 4,
                'name'        => 'Sistem Informasi',
                'price'       => 3500000,
                'price_label' => 'Rp 3.500.000',
                'duration'    => '14–30 hari kerja',
                'features'    => json_encode(['Database lengkap', 'Autentikasi user', 'Dashboard admin', 'Laporan otomatis', 'Revisi unlimited', 'Training & support 3 bulan']),
                'is_popular'  => false,
                'is_active'   => true,
                'sort_order'  => 3,
            ],
        ];

        foreach ($packages as $package) {
            DB::table('packages')->insert(array_merge($package, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
