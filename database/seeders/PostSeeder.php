<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Category;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // cari category by slug (bukan name)
        $category = Category::where('slug', 'news')->first();

        $post = Post::create([
            'slug' => 'welcome-to-our-hotel',
            'category_id' => $category?->id, // pakai nullsafe biar aman kalau belum ada
        ]);

        PostTranslation::create([
            'post_id' => $post->id,
            'locale' => 'en',
            'title' => 'Welcome to Our Hotel',
            'content' => 'Experience luxury and comfort in our hotel.',
        ]);

        PostTranslation::create([
            'post_id' => $post->id,
            'locale' => 'id',
            'title' => 'Selamat Datang di Hotel Kami',
            'content' => 'Nikmati kenyamanan dan kemewahan di hotel kami.',
        ]);
    }
}
