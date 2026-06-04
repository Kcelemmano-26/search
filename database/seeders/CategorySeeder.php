<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        collect([
            'Conférence',
            'Séminaire',
            'Webinaire',
            'Formation',
            'Bourse',
            'Hackathon',
            'Concours',
            'Appel à projet',
            'Financement',
            'Networking',
        ])->each(fn (string $name) => Category::updateOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name]
        ));
    }
}
