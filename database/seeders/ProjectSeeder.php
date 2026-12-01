<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $categoryIds = Category::pluck('id')->toArray();

        if (empty($categoryIds)) {
            $categoryId = Category::create(['name' => 'Web Development', 'slug' => 'web-development'])->id;
            $categoryIds = [$categoryId];
        }

        // Contoh array URL gambar dummy
        $sampleThumbnails = [
            'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1517694712202-14dd9538aa97?w=600&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&auto=format&fit=crop',
        ];

        for ($i = 1; $i <= 15; $i++) {
            $title = "Sample Project Ke-$i";
            Project::create([
                'category_id' => $categoryIds[array_rand($categoryIds)],
                'title' => $title,
                'slug' => Str::slug($title),
                'thumbnail' => $sampleThumbnails[array_rand($sampleThumbnails)],
                'short_description' => "Ini adalah deskripsi singkat untuk project ke-$i.",
                'description' => "Ini adalah deskripsi lengkap project ke-$i.",
                'status' => 'published',
                'is_featured' => false,
                // DITAMBAHKAN: Mengisi project_date acak dalam 30 hari terakhir
                'project_date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
            ]);
        }
    }
}
