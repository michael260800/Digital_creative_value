<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'name'       => 'Hana Wijaya',
                'role'       => 'Mahasiswa Teknik Informatika',
                'university' => 'UGM',
                'content'    => 'Alhamdulillah project skripsi saya jadi lebih menarik dengan animasi 2D dari Digital Creative Value. Kualitas bagus, responsif, dan sesuai deadline!',
                'rating'     => 5,
                'service_id' => 1,
                'is_featured' => true,
                'is_active'  => true,
                'sort_order' => 1,
            ],
            [
                'name'       => 'Budi Santoso',
                'role'       => 'Founder Startup Tech',
                'university' => 'ITB',
                'content'    => 'Website yang dibuatkan Digital Creative Value sangat responsif dan loading cepat. Tim mereka profesional dan mudah komunikasi.',
                'rating'     => 5,
                'service_id' => 4,
                'is_featured' => true,
                'is_active'  => true,
                'sort_order' => 2,
            ],
            [
                'name'       => 'Siti Nurhaliza',
                'role'       => 'Project Manager',
                'university' => 'Unair',
                'content'    => 'Motion graphics untuk campaign iklan kami luar biasa! Engagement meningkat 300% setelah pakai animasi mereka.',
                'rating'     => 5,
                'service_id' => 2,
                'is_featured' => true,
                'is_active'  => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            DB::table('testimonials')->insert(array_merge($testimonial, ['created_at' => now(), 'updated_at' => now()]));
        }
    }
}
