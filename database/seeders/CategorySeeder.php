<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $genres = [
            'Боевик', 'Комедия', 'Драма', 'Фантастика', 'Криминал',
            'Детские', 'Ужасы', 'Мелодрама', 'Триллер', 'Приключения',
        ];

        $created = [];
        foreach ($genres as $name) {
            $created[$name] = Category::factory()->create(['name' => $name]);
        }

        // Пример вложенных жанров (parent_id)
        Category::factory()->childOf($created['Детские']->id)->create(['name' => 'Мультфильмы']);
        Category::factory()->childOf($created['Фантастика']->id)->create(['name' => 'Космос']);
    }
}
