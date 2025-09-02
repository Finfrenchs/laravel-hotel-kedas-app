<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::create([
            'author_name' => 'Jane Smith',
            'position' => 'Guest',
            'content' => 'Amazing stay! The staff were very friendly and helpful.',
        ]);
    }
}
