<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Project;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_endpoint_returns_json_list(): void
    {
        Project::factory()->count(2)->create();
        $this
            ->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => ['*' => ['title', 'slug']]]);
    }

    public function test_project_detail_endpoint_finds_by_slug(): void
    {
        $project = Project::factory()->create();
        $this
            ->getJson('/api/projects/' . $project->slug)
            ->assertOk()
            ->assertJsonPath('data.slug', $project->slug);
    }

    // + test_categories_endpoint_returns_json: /api/categories, kunci id dan slug
}
