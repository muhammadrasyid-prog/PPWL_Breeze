<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $this->assertTrue(Cache::has('portfolio.featured'));
        $this->assertTrue(Cache::has('portfolio.skills'));

        $this->get(route('projects.public.index'))->assertOk();
        $this->assertTrue(Cache::has('portfolio.categories'));
    }
}
