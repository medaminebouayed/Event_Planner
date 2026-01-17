<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;


class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
         * Create some sample events for testing.
         * protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'place',
        'price',
        'category_id',
        'capacity',
        'image',
        'created_by',
        'is_free',
    ];
         */
        $events = [
            [
                'title' => 'Tech Conference 2024',
                'description' => 'A conference about the latest in technology.',
                'start_date' => '2024-09-15 09:00:00',
                'end_date' => '2024-09-15 17:00:00',
                'place' => 'New York City',
                'price' => 199.99,
                'category_id' => 1,
                'capacity' => 300,
                'image' => 'events/tech_conference.jpg',
                'created_by' => 6,
                'is_free' => false,
            ],
            [
                'title' => 'Art Workshop',
                'description' => 'A hands-on workshop for art enthusiasts.',
                'start_date' => '2024-10-05 10:00:00',
                'end_date' => '2024-10-05 15:00:00',
                'place' => 'San Francisco',
                'price' => 49.99,
                'category_id' => 2,
                'capacity' => 50,
                'image' => 'events/art_workshop.jpg',
                'created_by' => 6,
                'is_free' => false,
            ],
        ];

        foreach ($events as $event) {
            \App\Models\Event::firstOrCreate($event);
            //Storage::disk('public')->put($event['image'], file_get_contents('https://via.placeholder.com/600x400'));
        }
    }
}
