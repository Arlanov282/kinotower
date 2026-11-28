<?php

use App\Models\Film;
use App\Models\Rating;
use App\Models\User;

/*
| POST /api/v1/users/{user-id}/ratings
*/

test('POST /users/{id}/ratings добавляет оценку', function () {
    [$user, $token] = createUserWithToken();
    $film = Film::factory()->create(['name' => 'Black Mirror']);

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$user->id.'/ratings', [
            'film_id' => $film->id,
            'ball' => 5,
        ])
        ->assertCreated()
        ->assertJsonStructure(['id', 'film' => ['id', 'name'], 'score', 'created_at'])
        ->assertJson([
            'film' => ['id' => $film->id, 'name' => 'Black Mirror'],
            'score' => 5,
        ]);

    $this->assertDatabaseHas('ratings', ['user_id' => $user->id, 'film_id' => $film->id, 'ball' => 5]);
});

test('POST /users/{id}/ratings возвращает 401 если оценка уже есть', function () {
    [$user, $token] = createUserWithToken();
    $film = Film::factory()->create();
    Rating::factory()->create(['user_id' => $user->id, 'film_id' => $film->id, 'ball' => 3]);

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$user->id.'/ratings', ['film_id' => $film->id, 'ball' => 5])
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Score exist']);

    $this->assertDatabaseCount('ratings', 1);
});

test('POST /users/{id}/ratings возвращает 422 при неверной оценке', function () {
    [$user, $token] = createUserWithToken();
    $film = Film::factory()->create();

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$user->id.'/ratings', ['film_id' => $film->id, 'ball' => 6])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['ball']);

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$user->id.'/ratings', ['film_id' => 999999, 'ball' => 0])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['film_id', 'ball']);
});

test('POST /users/{id}/ratings возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->postJson('/api/v1/users/999999/ratings', ['film_id' => 1, 'ball' => 5])
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});

test('POST /users/{id}/ratings запрещает оценивать от имени другого пользователя', function () {
    [, $token] = createUserWithToken();
    $other = User::factory()->create();
    $film = Film::factory()->create();

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$other->id.'/ratings', ['film_id' => $film->id, 'ball' => 5])
        ->assertForbidden();
});

/*
| GET /api/v1/users/{user-id}/ratings
*/

test('GET /users/{id}/ratings возвращает оценки пользователя', function () {
    [$user, $token] = createUserWithToken();
    $film = Film::factory()->create(['name' => 'Black Mirror']);
    $rating = Rating::factory()->create(['user_id' => $user->id, 'film_id' => $film->id, 'ball' => 5]);
    Rating::factory()->create(); // чужая оценка

    $this->withToken($token)
        ->getJson('/api/v1/users/'.$user->id.'/ratings')
        ->assertOk()
        ->assertJsonCount(1, 'ratings')
        ->assertJson(['ratings' => [[
            'id' => $rating->id,
            'film' => ['id' => $film->id, 'name' => 'Black Mirror'],
            'score' => 5,
        ]]]);
});

test('GET /users/{id}/ratings возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->getJson('/api/v1/users/999999/ratings')
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});

/*
| DELETE /api/v1/users/{user-id}/ratings/{id}
*/

test('DELETE /users/{id}/ratings/{id} удаляет свою оценку', function () {
    [$user, $token] = createUserWithToken();
    $rating = Rating::factory()->create(['user_id' => $user->id]);

    $this->withToken($token)
        ->deleteJson('/api/v1/users/'.$user->id.'/ratings/'.$rating->id)
        ->assertNoContent();

    $this->assertDatabaseMissing('ratings', ['id' => $rating->id]);
});

test('DELETE /users/{id}/ratings/{id} возвращает 404 для неверного id оценки', function () {
    [$user, $token] = createUserWithToken();

    $this->withToken($token)
        ->deleteJson('/api/v1/users/'.$user->id.'/ratings/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Rating not found']);
});

test('DELETE /users/{id}/ratings/{id} не удаляет чужую оценку', function () {
    [$user, $token] = createUserWithToken();
    $foreign = Rating::factory()->create();

    $this->withToken($token)
        ->deleteJson('/api/v1/users/'.$user->id.'/ratings/'.$foreign->id)
        ->assertNotFound()
        ->assertExactJson(['message' => 'Rating not found']);

    $this->assertDatabaseHas('ratings', ['id' => $foreign->id]);
});

test('DELETE /users/{id}/ratings/{id} возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->deleteJson('/api/v1/users/999999/ratings/1')
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});
