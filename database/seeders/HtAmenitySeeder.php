<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HtAmenity;

class HtAmenitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $amenities = ['Free WiFi', 'Breakfast Included', 'Airport Pickup', 'Swimming Pool'];

        foreach ($amenities as $name) {
            HtAmenity::create(['name' => $name]);
        }
    }
}
