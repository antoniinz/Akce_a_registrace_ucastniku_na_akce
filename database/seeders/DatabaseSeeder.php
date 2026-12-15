<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Event::factory()->count(8)->create()->each(function (Event $event) {
            Registration::factory()->count(min(3, $event->capacity))->create(['event_id' => $event->id]);
        });

        Event::factory()->unpublished()->create(['title' => 'Neveřejná akce (koncept)']);
        Event::factory()->past()->create(['title' => 'Proběhlá akce']);
        Event::factory()->create(['title' => 'Plně obsazená akce', 'capacity' => 2])
            ->registrations()->saveMany(Registration::factory()->count(2)->make());
    }
}
