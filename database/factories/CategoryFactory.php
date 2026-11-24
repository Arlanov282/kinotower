<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Боевик', 'Комедия', 'Драма', 'Ужасы', 'Фантастика',
                'Триллер', 'Мелодрама', 'Детектив', 'Мультфильм', 'Приключения',
                'Документальный', 'Фэнтези', 'Криминал', 'Вестерн', 'Мюзикл',
            ]),
            'parent_id' => null,
        ];
    }

    // Подкатегория указанной категории
    public function childOf(int $parentId): static
    {
        return $this->state(fn () => ['parent_id' => $parentId]);
    }
}
