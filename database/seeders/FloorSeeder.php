<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Floor;

class FloorSeeder extends Seeder
{
    public function run(): void
    {
        // Insert or Update
        Floor::updateOrCreate(['name' => 'Ground Floor']);
        Floor::updateOrCreate(['name' => 'First Floor']);

        // Delete example
        Floor::where('name', 'Basement')->delete();
    }
}
