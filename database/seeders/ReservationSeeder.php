<?php

namespace Database\Seeders;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $room101 = Room::where('room_number', '101')->first();
        $room102 = Room::where('room_number', '102')->first();
        $john = Guest::where('email', 'john@example.com')->first();
        $jane = Guest::where('email', 'jane@example.com')->first();

        if (! $room101 || ! $room102 || ! $john || ! $jane) {
            return;
        }

        Reservation::updateOrCreate(
            [
                'room_id' => $room101->id,
                'guest_id' => $john->id,
                'check_in_date' => now()->addDay()->toDateString(),
                'check_out_date' => now()->addDays(3)->toDateString(),
            ],
            [
                'number_of_guests' => 1,
                'total_price' => 160,
                'status' => 'confirmed',
                'special_requests' => 'Late evening check-in.',
            ]
        );
        $room101->update(['status' => 'booked']);

        Reservation::updateOrCreate(
            [
                'room_id' => $room102->id,
                'guest_id' => $jane->id,
                'check_in_date' => now()->subDay()->toDateString(),
                'check_out_date' => now()->addDay()->toDateString(),
            ],
            [
                'number_of_guests' => 2,
                'total_price' => 240,
                'status' => 'checked_in',
                'special_requests' => 'Extra towels requested.',
            ]
        );
        $room102->update(['status' => 'booked']);
    }
}
