<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\EventTranslation;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'slug' => 'summer-festival',
                'start_date' => '2025-06-01',
                'end_date' => '2025-06-10',
                'image' => 'events/summer.jpg',
                'translations' => [
                    ['locale' => 'en', 'title' => 'Summer Festival', 'description' => 'Enjoy our annual summer festival with live music and food.'],
                    ['locale' => 'id', 'title' => 'Festival Musim Panas', 'description' => 'Nikmati festival musim panas tahunan dengan musik dan makanan.'],
                ]
            ],
            [
                'slug' => 'new-year-party',
                'start_date' => '2025-12-31',
                'end_date' => '2026-01-01',
                'image' => 'events/newyear.jpg',
                'translations' => [
                    ['locale' => 'en', 'title' => 'New Year Party', 'description' => 'Celebrate New Year with us at our luxury hotel.'],
                    ['locale' => 'id', 'title' => 'Pesta Tahun Baru', 'description' => 'Rayakan tahun baru bersama kami di hotel mewah.'],
                ]
            ],
        ];

        foreach ($events as $eventData) {
            $translations = $eventData['translations'];
            unset($eventData['translations']);

            $event = Event::create($eventData);

            foreach ($translations as $trans) {
                EventTranslation::create([
                    'event_id' => $event->id,
                    'locale' => $trans['locale'],
                    'title' => $trans['title'],
                    'description' => $trans['description'],
                ]);
            }
        }
    }
}
