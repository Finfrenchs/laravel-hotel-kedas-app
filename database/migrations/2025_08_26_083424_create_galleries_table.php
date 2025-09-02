<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('cover_image')->nullable(); // gambar utama gallery
            $table->string('video_url')->nullable();   // dukung video YouTube/Vimeo/MP4
            $table->timestamps();
        });

        Schema::create('gallery_metas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained()->onDelete('cascade');
            $table->string('key');
            $table->text('value')->nullable();
        });

        Schema::create('gallery_meta_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_meta_id')->constrained()->onDelete('cascade');
            $table->string('locale')->index();
            $table->text('value')->nullable();
            $table->unique(['gallery_meta_id','locale']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
        Schema::dropIfExists('gallery_meta');
        Schema::dropIfExists('gallery_meta_translations');
    }
};
