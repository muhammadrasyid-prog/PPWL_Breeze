<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\Experience;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PortfolioContentCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_experience_page_is_cached_and_admin_changes_invalidate_its_cache(): void
    {
        Experience::create([
            'title' => 'Existing experience',
            'description' => 'Existing description',
            'sort_order' => 1,
        ]);

        $this->get(route('experience'))->assertOk();
        $this->assertTrue(Cache::has('portfolio.experiences'));

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('post.experiences.store'), [
                'period' => '2026',
                'title' => 'New experience',
                'description' => 'New description',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('post.experiences.index'));

        $this->assertFalse(Cache::has('portfolio.experiences'));
        $this->get(route('experience'))->assertSee('New experience');
    }

    public function test_education_page_is_cached_and_admin_changes_invalidate_its_cache(): void
    {
        Education::create([
            'title' => 'Existing education',
            'description' => 'Existing description',
            'sort_order' => 1,
        ]);

        $this->get(route('education'))->assertOk();
        $this->assertTrue(Cache::has('portfolio.educations'));

        $this->actingAs(User::factory()->create(['role' => 'admin']))
            ->post(route('post.educations.store'), [
                'period' => '2026',
                'title' => 'New education',
                'description' => 'New description',
                'sort_order' => 2,
            ])
            ->assertRedirect(route('post.educations.index'));

        $this->assertFalse(Cache::has('portfolio.educations'));
        $this->get(route('education'))->assertSee('New education');
    }
}
