<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\HtBooking;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil beberapa booking untuk dicetak invoice
        $bookings = HtBooking::take(5)->get();

        foreach ($bookings as $index => $booking) {
            Invoice::create([
                'ht_booking_id' => $booking->id,
                'invoice_number' => 'INV-' . str_pad($index + 1, 5, '0', STR_PAD_LEFT),
                'invoice_date' => now(),
                'amount' => $booking->total_amount ?? 1500000,
                'status' => $index % 2 === 0 ? 'paid' : 'unpaid',
            ]);
        }
    }
}
