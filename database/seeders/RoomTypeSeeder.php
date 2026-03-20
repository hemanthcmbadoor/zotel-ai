<?php

namespace Database\Seeders;

use App\Models\RoomInventory;
use App\Models\RoomType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['name' => 'Standard', 'base_price' => 100],
            ['name' => 'Deluxe', 'base_price' => 180],
        ];

        foreach ($types as $type) {
            $roomType = RoomType::create($type);
            
            // Generate 30 days of inventory
            for ($i = 0; $i < 30; $i++) {
                RoomInventory::create([
                    'room_type_id' => $roomType->id,
                    'date' => now()->addDays($i)->format('Y-m-d'),
                    'total_inventory' => 5,
                    'booked_count' => rand(0, 5), // Randomize for testing "Sold Out"
                ]);
            }
        }
    }
}
