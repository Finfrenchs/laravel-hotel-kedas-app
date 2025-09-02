<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;
use App\Models\PageTranslation;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $about = Page::create(['slug' => 'about-us']);

        PageTranslation::create([
            'page_id' => $about->id,
            'locale' => 'en',
            'title' => 'About Us',
            'content' => 'We are a luxury hotel offering the best services.',
        ]);
    }
}
