<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;

beforeEach(function () {
    createGenders();
});

test('GET /categories возвращает жанры с родителем и количеством фильмов', function () {
    $action = Category::factory()->create(['name' => 'Боевик']);
    $western = Category::factory()->create(['name' => 'Вестерн', 'parent_id' => $action->id]);
    Film::factory()->count(2)->create()->each(fn ($f) => $f->categories()->attach($western->id));

    $this->getJson('/api/v1/categories')
        ->assertOk()
        ->assertExactJson([
            'categories' => [
                ['id' => $action->id, 'name' => 'Боевик', 'parentCategory' => null, 'filmCount' => 0],
                [
                    'id' => $western->id,
                    'name' => 'Вестерн',
                    'parentCategory' => ['id' => $action->id, 'name' => 'Боевик'],
                    'filmCount' => 2,
                ],
            ],
        ]);
});

test('GET /categories не показывает удалённые жанры', function () {
    Category::factory()->create();
    Category::factory()->create()->delete();

    $this->getJson('/api/v1/categories')->assertOk()->assertJsonCount(1, 'categories');
});

test('GET /countries возвращает страны с количеством фильмов', function () {
    $country = Country::factory()->create(['name' => 'Pakistan']);
    Film::factory()->count(3)->create(['country_id' => $country->id]);

    $this->getJson('/api/v1/countries')
        ->assertOk()
        ->assertExactJson([
            'countries' => [
                ['id' => $country->id, 'name' => 'Pakistan', 'filmCount' => 3],
            ],
        ]);
});

test('GET /genders возвращает список полов', function () {
    $genders = \App\Models\Gender::orderBy('id')->get();

    $this->getJson('/api/v1/genders')
        ->assertOk()
        ->assertExactJson([
            'genders' => [
                ['id' => $genders[0]->id, 'name' => 'Мужской'],
                ['id' => $genders[1]->id, 'name' => 'Женский'],
            ],
        ]);
});
