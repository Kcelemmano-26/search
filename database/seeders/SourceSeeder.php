<?php

namespace Database\Seeders;

use App\Models\Source;
use Illuminate\Database\Seeder;

class SourceSeeder extends Seeder
{
    public function run(): void
    {
        collect([
            ['name' => 'Eventbrite', 'url' => 'https://www.eventbrite.com', 'scraping_frequency' => 'daily'],
            ['name' => 'Meetup', 'url' => 'https://www.meetup.com', 'scraping_frequency' => 'daily'],
            ['name' => 'LinkedIn', 'url' => 'https://www.linkedin.com/events', 'scraping_frequency' => 'weekly'],
            ['name' => 'Universities', 'url' => 'https://example.edu/opportunities', 'scraping_frequency' => 'weekly'],
            ['name' => 'NGOs', 'url' => 'https://example.org/opportunities', 'scraping_frequency' => 'weekly'],
        ])->each(fn (array $source) => Source::updateOrCreate(
            ['name' => $source['name']],
            $source + ['status' => 'active']
        ));
    }
}
