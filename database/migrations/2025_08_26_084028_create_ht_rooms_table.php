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
        Schema::create('ht_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price',12,2);
            $table->integer('capacity')->default(1);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('ht_room_amenity', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ht_room_id')->constrained('ht_rooms')->onDelete('cascade');
            $table->foreignId('ht_amenity_id')->constrained('ht_amenities')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ht_rooms');
        Schema::dropIfExists('ht_room_amenity');
    }
};
