<?php

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;

beforeEach(function () {
    createGenders();
});

/*
| GET /api/v1/films
*/

test('GET /films возвращает список фильмов в нужном формате', function () {
    $country = Country::factory()->create(['name' => 'США']);
    $category = Category::factory()->create(['name' => 'Драма']);
    $film = Film::factory()->create(['name' => 'Интерстеллар', 'country_id' => $country->id]);
    $film->categories()->attach($category->id);

    Rating::factory()->create(['film_id' => $film->id, 'ball' => 4]);
    Rating::factory()->create(['film_id' => $film->id, 'ball' => 5]);
    Review::factory()->approved()->create(['film_id' => $film->id]);
    Review::factory()->create(['film_id' => $film->id]); // не одобрен — не считается

    $response = $this->getJson('/api/v1/films');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/json')
        ->assertJsonStructure([
            'page', 'size', 'total',
            'films' => [[
                'id', 'name', 'duration', 'year_of_issue', 'age',
                'link_img', 'link_kinopoisk', 'link_video', 'created_at',
                'country' => ['id', 'name'],
                'categories' => [['id', 'name']],
                'ratingAvg', 'reviewCount',
            ]],
        ])
        ->assertJson([
            'page' => 1,
            'size' => 1,
            'total' => 1,
            'films' => [[
                'id' => $film->id,
                'name' => 'Интерстеллар',
                'link_img' => null,
                'country' => ['id' => $country->id, 'name' => 'США'],
                'categories' => [['id' => $category->id, 'name' => 'Драма']],
                'ratingAvg' => 4.5,
                'reviewCount' => 1,
            ]],
        ]);

    // Дата в формате ISO-8601: 2023-01-31T21:59:35.000Z
    expect($response->json('films.0.created_at'))
        ->toMatch('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}Z$/');
});

test('GET /films поддерживает пагинацию page и size', function () {
    Film::factory()->count(5)->create();

    $this->getJson('/api/v1/films?page=2&size=2')
        ->assertOk()
        ->assertJson(['page' => 2, 'size' => 2, 'total' => 5])
        ->assertJsonCount(2, 'films');

    // Последняя страница неполная — size меньше запрошенного
    $this->getJson('/api/v1/films?page=3&size=2')
        ->assertOk()
        ->assertJson(['page' => 3, 'size' => 1, 'total' => 5]);
});

test('GET /films по умолчанию сортирует по названию по возрастанию', function () {
    Film::factory()->create(['name' => 'Bravo']);
    Film::factory()->create(['name' => 'Alpha']);
    Film::factory()->create(['name' => 'Charlie']);

    $names = $this->getJson('/api/v1/films')->assertOk()->json('films.*.name');

    expect($names)->toBe(['Alpha', 'Bravo', 'Charlie']);
});

test('GET /films сортирует по году по убыванию', function () {
    Film::factory()->create(['name' => 'A', 'year_of_issue' => 2000]);
    Film::factory()->create(['name' => 'B', 'year_of_issue' => 2020]);
    Film::factory()->create(['name' => 'C', 'year_of_issue' => 2010]);

    $years = $this->getJson('/api/v1/films?sortBy=year&sortDir=desc')
        ->assertOk()
        ->json('films.*.year_of_issue');

    expect($years)->toBe([2020, 2010, 2000]);
});

test('GET /films сортирует по среднему рейтингу', function () {
    $low = Film::factory()->create(['name' => 'Low']);
    $high = Film::factory()->create(['name' => 'High']);
    Rating::factory()->create(['film_id' => $low->id, 'ball' => 2]);
    Rating::factory()->create(['film_id' => $high->id, 'ball' => 5]);

    $names = $this->getJson('/api/v1/films?sortBy=rating&sortDir=desc')
        ->assertOk()
        ->json('films.*.name');

    expect($names)->toBe(['High', 'Low']);
});

test('GET /films фильтрует по жанру', function () {
    $drama = Category::factory()->create(['name' => 'Драма']);
    $comedy = Category::factory()->create(['name' => 'Комедия']);
    $film1 = Film::factory()->create();
    $film2 = Film::factory()->create();
    $film1->categories()->attach($drama->id);
    $film2->categories()->attach($comedy->id);

    $this->getJson('/api/v1/films?category='.$drama->id)
        ->assertOk()
        ->assertJson(['total' => 1])
        ->assertJsonPath('films.0.id', $film1->id);
});

test('GET /films фильтрует по стране', function () {
    $usa = Country::factory()->create();
    $russia = Country::factory()->create();
    $film = Film::factory()->create(['country_id' => $russia->id]);
    Film::factory()->create(['country_id' => $usa->id]);

    $this->getJson('/api/v1/films?country='.$russia->id)
        ->assertOk()
        ->assertJson(['total' => 1])
        ->assertJsonPath('films.0.id', $film->id);
});

test('GET /films ищет по названию', function () {
    Film::factory()->create(['name' => 'Black Mirror']);
    Film::factory()->create(['name' => 'Matrix']);

    $this->getJson('/api/v1/films?search=mirror')
        ->assertOk()
        ->assertJson(['total' => 1])
        ->assertJsonPath('films.0.name', 'Black Mirror');
});

test('GET /films не показывает удалённые фильмы', function () {
    Film::factory()->create();
    Film::factory()->create()->delete();

    $this->getJson('/api/v1/films')->assertOk()->assertJson(['total' => 1]);
});

test('GET /films возвращает 422 при неверных параметрах', function () {
    $this->getJson('/api/v1/films?size=0')->assertStatus(422);
    $this->getJson('/api/v1/films?page=0')->assertStatus(422);
    $this->getJson('/api/v1/films?sortBy=duration')->assertStatus(422);
    $this->getJson('/api/v1/films?sortDir=up')->assertStatus(422);
});

/*
| GET /api/v1/films/{id}
*/

test('GET /films/{id} возвращает фильм', function () {
    $film = Film::factory()->create(['name' => 'Black Mirror']);
    Rating::factory()->create(['film_id' => $film->id, 'ball' => 3]);

    $this->getJson('/api/v1/films/'.$film->id)
        ->assertOk()
        ->assertJsonStructure([
            'id', 'name', 'duration', 'year_of_issue', 'age', 'link_img',
            'link_kinopoisk', 'link_video', 'created_at', 'country' => ['id', 'name'],
            'categories', 'ratingAvg', 'reviewCount',
        ])
        ->assertJson(['id' => $film->id, 'name' => 'Black Mirror', 'ratingAvg' => 3]);
});

test('GET /films/{id} возвращает 404 для неверного id', function () {
    $this->getJson('/api/v1/films/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Film not found']);
});

/*
| GET /api/v1/films/{id}/reviews
*/

test('GET /films/{id}/reviews возвращает только одобренные отзывы', function () {
    $film = Film::factory()->create();
    $approved = Review::factory()->approved()->create(['film_id' => $film->id, 'message' => 'Very Good!']);
    Review::factory()->create(['film_id' => $film->id]); // не одобрен

    $this->getJson('/api/v1/films/'.$film->id.'/reviews')
        ->assertOk()
        ->assertJsonCount(1, 'reviews')
        ->assertJsonStructure(['reviews' => [['id', 'user' => ['id', 'fio'], 'message', 'created_at']]])
        ->assertJson(['reviews' => [[
            'id' => $approved->id,
            'user' => ['id' => $approved->user_id, 'fio' => $approved->user->fio],
            'message' => 'Very Good!',
        ]]]);
});

test('GET /films/{id}/reviews возвращает 404 для неверного id', function () {
    $this->getJson('/api/v1/films/999999/reviews')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Film not found']);
});
