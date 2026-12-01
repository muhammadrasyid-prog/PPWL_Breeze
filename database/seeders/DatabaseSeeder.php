<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PostTableSeeder::class,
            PostRandomSeeder::class,
            PortfolioContentSeeder::class,
        ]);

        $webCategory = Category::firstOrCreate(['name' => 'Web Development']);
        $mobileCategory = Category::firstOrCreate(['name' => 'Mobile Development']);

        $laravel = Technology::firstOrCreate(['name' => 'Laravel']);
        $tailwind = Technology::firstOrCreate(['name' => 'Tailwind CSS']);
        $flutter = Technology::firstOrCreate(['name' => 'Flutter']);

        $php = Skill::firstOrCreate(['name' => 'PHP'], ['level' => 'Advanced']);
        $javascript = Skill::firstOrCreate(['name' => 'JavaScript'], ['level' => 'Intermediate']);
        $uiUx = Skill::firstOrCreate(['name' => 'UI/UX Design'], ['level' => 'Intermediate']);

        Project::query()->each(function (Project $project) use (
            $webCategory,
            $mobileCategory,
            $laravel,
            $tailwind,
            $flutter,
            $php,
            $javascript,
            $uiUx,
        ): void {
            $isMobileProject = $project->getKey() % 2 === 0;
            $project->update([
                'category_id' => $isMobileProject
                    ? $mobileCategory->id
                    : $webCategory->id,
            ]);
            $project->technologies()->syncWithoutDetaching(
                $isMobileProject
                    ? [$flutter->id]
                    : [$laravel->id, $tailwind->id],
            );
            $project->skills()->syncWithoutDetaching(
                $isMobileProject
                    ? [$javascript->id, $uiUx->id]
                    : [$php->id, $javascript->id],
            );
        });
    }
}
