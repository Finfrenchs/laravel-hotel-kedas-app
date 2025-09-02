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
        Schema::create('ht_booking_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ht_booking_id')->constrained('ht_bookings')->onDelete('cascade');
            $table->foreignId('ht_room_id')->constrained('ht_rooms')->onDelete('cascade');
            $table->date('check_in');
            $table->date('check_out');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ht_booking_rooms');
    }
};
