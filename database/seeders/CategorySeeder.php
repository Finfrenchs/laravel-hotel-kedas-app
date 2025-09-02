<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\CategoryTranslation;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'news',
                'translations' => [
                    ['locale' => 'en', 'name' => 'News', 'description' => 'Latest news and updates'],
                    ['locale' => 'id', 'name' => 'Berita', 'description' => 'Berita dan informasi terbaru'],
                ]
            ],
            [
                'slug' => 'offers',
                'translations' => [
                    ['locale' => 'en', 'name' => 'Special Offers', 'description' => 'Exclusive hotel promotions'],
                    ['locale' => 'id', 'name' => 'Promo Spesial', 'description' => 'Promo eksklusif hotel'],
                ]
            ],
        ];

        foreach ($categories as $data) {
            $translations = $data['translations'];
            unset($data['translations']);

            $category = Category::create($data);

            foreach ($translations as $trans) {
                CategoryTranslation::create([
                    'category_id' => $category->id,
                    'locale' => $trans['locale'],
                    'name' => $trans['name'],
                    'description' => $trans['description'],
                ]);
            }
        }
    }
}
