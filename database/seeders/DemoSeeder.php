<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Демо-данные, чтобы в админке было что показать:
 * пользователи, фильмы, отзывы и оценки.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::factory()->count(10)->create();

        // [название, страна, жанры, год, длительность, возраст]
        $films = [
            ['Один дома', 'США', ['Комедия', 'Детские'], 1990, 103, 0],
            ['Интерстеллар', 'США', ['Драма', 'Фантастика'], 2014, 169, 12],
            ['Матрица', 'США', ['Боевик', 'Фантастика'], 1999, 136, 16],
            ['Брат', 'Россия', ['Драма', 'Криминал'], 1997, 99, 16],
            ['1+1', 'Франция', ['Комедия', 'Драма'], 2011, 112, 16],
            ['Король Лев', 'США', ['Драма', 'Детские'], 1994, 88, 0],
        ];

        $messages = [
            'Отличный фильм, пересматривал несколько раз!',
            'Неплохо, но концовка слабая.',
            'Шедевр, всем советую.',
            'Ожидал большего.',
            'Актёры сыграли великолепно.',
        ];

        foreach ($films as [$name, $country, $genres, $year, $duration, $age]) {
            $film = Film::create([
                'name' => $name,
                'country_id' => Country::where('name', $country)->value('id'),
                'duration' => $duration,
                'year_of_issue' => $year,
                'age' => $age,
                'link_video' => 'https://example.com/video/'.$year,
            ]);
            $film->categories()->attach(Category::whereIn('name', $genres)->pluck('id'));

            foreach ($users->random(4) as $user) {
                Rating::create(['film_id' => $film->id, 'user_id' => $user->id, 'ball' => rand(6, 10)]);
            }
            foreach ($users->random(2) as $user) {
                Review::create([
                    'film_id' => $film->id,
                    'user_id' => $user->id,
                    'message' => $messages[array_rand($messages)],
                    'is_approved' => (bool) rand(0, 1),
                ]);
            }
        }
    }
}
