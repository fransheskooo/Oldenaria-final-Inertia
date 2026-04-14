<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guest;

class GuestSeeder extends Seeder
{
    public function run(): void
    {
        $guests = [
            ['first_name' => 'John', 'last_name' => 'Doe', 'email' => 'john@example.com', 'phone' => '+1234567890', 'address' => '123 Main St, NY', 'id_card_number' => 'ID123456'],
            ['first_name' => 'Jane', 'last_name' => 'Smith', 'email' => 'jane@example.com', 'phone' => '+1234567891', 'address' => '456 Oak Ave, LA', 'id_card_number' => 'ID123457'],
            ['first_name' => 'Mike', 'last_name' => 'Johnson', 'email' => 'mike@example.com', 'phone' => '+1234567892', 'address' => '789 Pine Rd, TX', 'id_card_number' => 'ID123458'],
        ];

        foreach ($guests as $guest) {
            Guest::updateOrCreate(
                ['email' => $guest['email']],
                $guest
            );
        }
    }
}
