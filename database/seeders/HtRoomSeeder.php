<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HtRoom;
use App\Models\HtAmenity;

class HtRoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $room = HtRoom::create([
            'name' => 'Deluxe Room',
            'price' => 750000,
            'capacity' => 2,
            'description' => 'Spacious deluxe room with city view.',
        ]);

        $room->amenities()->attach(HtAmenity::pluck('id')->random(2));
    }
}
