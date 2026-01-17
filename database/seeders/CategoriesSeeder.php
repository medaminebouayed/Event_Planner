<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Conference'],
            ['name' => 'Workshop'],
            ['name' => 'Webinar'],
            ['name' => 'Meetup'],
            ['name' => 'Concert'],
            ['name' => 'Festival'],
            ['name' => 'Exhibition'],
            ['name' => 'Networking Event'],
        ];

        foreach ($categories as $category) {
            \App\Models\Categorie::firstOrCreate($category);
        }
    }
}
