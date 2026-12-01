<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_profile_saya(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get(route('profile.saya'));

        $response
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email);
    }

    public function test_guest_is_redirected_from_profile_saya(): void
    {
        $this->get(route('profile.saya'))->assertRedirect('/login');
    }
}
