<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        // Insert or Update
        Room::updateOrCreate(
            ['name' => 'Room 101'],
            ['building_id' => 1, 'floor_id' => 1, 'description' => 'Updated: Conference Room']
        );

        Room::updateOrCreate(
            ['name' => 'Room 201'],
            ['building_id' => 1, 'floor_id' => 2, 'description' => 'Updated: Office Room']
        );

        // Delete example
        Room::where('name', 'Old Storage Room')->delete();
    }
}
