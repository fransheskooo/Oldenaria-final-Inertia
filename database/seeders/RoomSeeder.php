<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['room_number' => '101', 'room_type' => 'Standard Single', 'price_per_night' => 80, 'capacity' => 1, 'status' => 'available', 'description' => 'Cozy single room with city view'],
            ['room_number' => '102', 'room_type' => 'Standard Double', 'price_per_night' => 120, 'capacity' => 2, 'status' => 'available', 'description' => 'Comfortable double room'],
            ['room_number' => '103', 'room_type' => 'Deluxe King', 'price_per_night' => 180, 'capacity' => 2, 'status' => 'available', 'description' => 'Luxurious king bed with ocean view'],
            ['room_number' => '104', 'room_type' => 'Family Suite', 'price_per_night' => 250, 'capacity' => 4, 'status' => 'available', 'description' => 'Spacious suite for family'],
            ['room_number' => '105', 'room_type' => 'Presidential', 'price_per_night' => 500, 'capacity' => 6, 'status' => 'maintenance', 'description' => 'Ultimate luxury experience'],
        ];

        foreach ($rooms as $room) {
            Room::updateOrCreate(
                ['room_number' => $room['room_number']],
                $room
            );
        }
    }
}
