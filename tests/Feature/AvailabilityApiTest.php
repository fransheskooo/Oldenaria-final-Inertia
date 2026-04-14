<?php

namespace Tests\Feature;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_availability_api_returns_only_rooms_available_for_dates(): void
    {
        $user = User::factory()->create();

        $availableRoom = Room::create([
            'room_number' => '201',
            'room_type' => 'Deluxe King',
            'price_per_night' => 180,
            'capacity' => 2,
            'status' => 'available',
        ]);

        $bookedRoom = Room::create([
            'room_number' => '202',
            'room_type' => 'Standard Double',
            'price_per_night' => 120,
            'capacity' => 2,
            'status' => 'available',
        ]);

        $guest = Guest::create([
            'first_name' => 'Test',
            'last_name' => 'Guest',
            'email' => 'guest@example.com',
            'phone' => '123456789',
        ]);

        Reservation::create([
            'room_id' => $bookedRoom->id,
            'guest_id' => $guest->id,
            'check_in_date' => '2026-04-20',
            'check_out_date' => '2026-04-22',
            'number_of_guests' => 2,
            'total_price' => 240,
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->getJson('/api/check-availability?check_in=2026-04-20&check_out=2026-04-22');

        $response->assertOk();
        $response->assertJsonCount(1, 'available_rooms');
        $response->assertJsonFragment(['room_number' => $availableRoom->room_number]);
    }
}
