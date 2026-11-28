<?php

use App\Models\Film;
use App\Models\Review;
use App\Models\User;

/*
| POST /api/v1/users/{user-id}/reviews
*/

test('POST /users/{id}/reviews добавляет отзыв', function () {
    [$user, $token] = createUserWithToken();
    $film = Film::factory()->create(['name' => 'Black Mirror']);

    $response = $this->withToken($token)
        ->postJson('/api/v1/users/'.$user->id.'/reviews', [
            'film_id' => $film->id,
            'message' => 'Very Good!',
        ]);

    $response->assertCreated()
        ->assertJsonStructure(['id', 'film' => ['id', 'name'], 'message', 'is_approved', 'created_at'])
        ->assertJson([
            'film' => ['id' => $film->id, 'name' => 'Black Mirror'],
            'message' => 'Very Good!',
            'is_approved' => 0,
        ]);

    $this->assertDatabaseHas('reviews', [
        'user_id' => $user->id,
        'film_id' => $film->id,
        'message' => 'Very Good!',
        'is_approved' => 0,
    ]);
});

test('POST /users/{id}/reviews возвращает 422 при неверных данных', function () {
    [$user, $token] = createUserWithToken();

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$user->id.'/reviews', [
            'film_id' => 999999,
            'message' => 'abc',
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['film_id', 'message']);
});

test('POST /users/{id}/reviews возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->postJson('/api/v1/users/999999/reviews', ['film_id' => 1, 'message' => 'Very Good!'])
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});

test('POST /users/{id}/reviews запрещает писать от имени другого пользователя', function () {
    [, $token] = createUserWithToken();
    $other = User::factory()->create();
    $film = Film::factory()->create();

    $this->withToken($token)
        ->postJson('/api/v1/users/'.$other->id.'/reviews', ['film_id' => $film->id, 'message' => 'Very Good!'])
        ->assertForbidden();

    $this->assertDatabaseCount('reviews', 0);
});

/*
| GET /api/v1/users/{user-id}/reviews
*/

test('GET /users/{id}/reviews возвращает все отзывы пользователя', function () {
    [$user, $token] = createUserWithToken();
    $film = Film::factory()->create(['name' => 'Black Mirror']);
    $review = Review::factory()->approved()->create([
        'user_id' => $user->id,
        'film_id' => $film->id,
        'message' => 'Very Good!',
    ]);
    Review::factory()->create(['user_id' => $user->id]); // не одобренный тоже показывается
    Review::factory()->create(); // чужой отзыв не показывается

    $response = $this->withToken($token)->getJson('/api/v1/users/'.$user->id.'/reviews');

    $response->assertOk()
        ->assertJsonCount(2, 'reviews')
        ->assertJsonStructure(['reviews' => [['id', 'film' => ['id', 'name'], 'message', 'is_approved', 'created_at']]]);

    expect(collect($response->json('reviews'))->firstWhere('id', $review->id))
        ->toMatchArray([
            'film' => ['id' => $film->id, 'name' => 'Black Mirror'],
            'message' => 'Very Good!',
            'is_approved' => 1,
        ]);
});

test('GET /users/{id}/reviews возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->getJson('/api/v1/users/999999/reviews')
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});

/*
| DELETE /api/v1/users/{user-id}/reviews/{id}
*/

test('DELETE /users/{id}/reviews/{id} удаляет свой отзыв', function () {
    [$user, $token] = createUserWithToken();
    $review = Review::factory()->create(['user_id' => $user->id]);

    $this->withToken($token)
        ->deleteJson('/api/v1/users/'.$user->id.'/reviews/'.$review->id)
        ->assertNoContent();

    $this->assertSoftDeleted('reviews', ['id' => $review->id]);
});

test('DELETE /users/{id}/reviews/{id} возвращает 404 для неверного id отзыва', function () {
    [$user, $token] = createUserWithToken();

    $this->withToken($token)
        ->deleteJson('/api/v1/users/'.$user->id.'/reviews/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'Review not found']);
});

test('DELETE /users/{id}/reviews/{id} не удаляет чужой отзыв', function () {
    [$user, $token] = createUserWithToken();
    $foreign = Review::factory()->create();

    $this->withToken($token)
        ->deleteJson('/api/v1/users/'.$user->id.'/reviews/'.$foreign->id)
        ->assertNotFound()
        ->assertExactJson(['message' => 'Review not found']);

    $this->assertNotSoftDeleted('reviews', ['id' => $foreign->id]);
});

test('DELETE /users/{id}/reviews/{id} возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->deleteJson('/api/v1/users/999999/reviews/1')
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});
