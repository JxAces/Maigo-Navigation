<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Building;

class BuildingSeeder extends Seeder
{
    public function run(): void
    {
        // Insert or Update
        Building::updateOrCreate(
            ['name' => 'Main Building'], // Search criteria
            ['description' => 'Updated: Main office building']
        );

        // Example of deleting a specific record (for demonstration)
        Building::where('name', 'Old Building')->delete();
    }
}
