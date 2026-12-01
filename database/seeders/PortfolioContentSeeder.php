<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class PortfolioContentSeeder extends Seeder
{
    public function run(): void
    {
        Experience::firstOrCreate(
            ['title' => 'Mahasiswa Teknologi Rekayasa Perangkat Lunak'],
            [
                'period' => '2025 - Sekarang',
                'description' => 'Mengembangkan aplikasi web dan mempelajari perancangan sistem, pemrograman, basis data, serta praktik pengembangan perangkat lunak.',
                'sort_order' => 1,
            ],
        );
        Experience::firstOrCreate(
            ['title' => 'Pengembangan Aplikasi Web'],
            [
                'period' => 'Proyek Akademik',
                'description' => 'Mengerjakan proyek portfolio dan aplikasi web menggunakan Laravel, PHP, database relasional, serta Tailwind CSS.',
                'sort_order' => 2,
            ],
        );

        Education::firstOrCreate(
            ['title' => 'SMK Negeri 2 Depok Sleman'],
            [
                'description' => 'Mempelajari dasar-dasar keahlian dan mempersiapkan diri untuk melanjutkan pendidikan di bidang teknologi.',
                'sort_order' => 1,
            ],
        );
        Education::firstOrCreate(
            ['title' => 'D4 Teknologi Rekayasa Perangkat Lunak'],
            [
                'description' => 'Sekolah Vokasi UGM, dengan fokus pada pengembangan web, pemrograman, database, dan pembuatan aplikasi.',
                'sort_order' => 2,
            ],
        );
    }
}
