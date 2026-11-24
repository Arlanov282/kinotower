<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            'Россия', 'США', 'Франция', 'Великобритания', 'Германия',
            'Италия', 'Япония', 'Южная Корея', 'Индия', 'Канада',
        ];

        // Создаём через фабрику, подставляя конкретные названия
        foreach ($countries as $name) {
            Country::factory()->create(['name' => $name]);
        }
    }
}
