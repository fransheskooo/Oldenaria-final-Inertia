<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndProtectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_are_accessible(): void
    {
        $this->get(route('home'))->assertOk();
        $this->get(route('login'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_protected_pages_redirect_guests_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('rooms.index'))->assertRedirect(route('login'));
        $this->get(route('guests.index'))->assertRedirect(route('login'));
        $this->get(route('reservations.index'))->assertRedirect(route('login'));
    }

    public function test_registered_user_can_access_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('rooms.create'))->assertOk();
        $this->actingAs($user)->get(route('guests.create'))->assertOk();
        $this->actingAs($user)->get(route('reservations.create'))->assertOk();
    }
}
