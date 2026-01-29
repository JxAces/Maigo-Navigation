<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            BuildingSeeder::class,
            FloorSeeder::class,
            RoomSeeder::class,
            UserSeeder::class,
        ]);
    }
}
