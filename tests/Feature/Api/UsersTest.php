<?php

use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;

/*
| GET /api/v1/users/{id}
*/

test('GET /users/{id} возвращает данные пользователя', function () {
    [$user, $token] = createUserWithToken(['fio' => 'Ivanov Ivan', 'birthday' => '2006-04-15']);
    Review::factory()->count(2)->create(['user_id' => $user->id]);
    Rating::factory()->count(3)->create(['user_id' => $user->id]);

    $this->withToken($token)
        ->getJson('/api/v1/users/'.$user->id)
        ->assertOk()
        ->assertExactJson([
            'id' => $user->id,
            'fio' => 'Ivanov Ivan',
            'email' => $user->email,
            'birthday' => '2006-04-15',
            'gender' => ['id' => $user->gender->id, 'name' => $user->gender->name],
            'reviewCount' => 2,
            'ratingCount' => 3,
        ]);
});

test('GET /users/{id} возвращает 404 для несуществующего пользователя', function () {
    [, $token] = createUserWithToken();

    $this->withToken($token)
        ->getJson('/api/v1/users/999999')
        ->assertNotFound()
        ->assertExactJson(['message' => 'User not found']);
});

test('GET /users/{id} запрещает смотреть чужие данные', function () {
    [, $token] = createUserWithToken();
    $other = User::factory()->create();

    $this->withToken($token)
        ->getJson('/api/v1/users/'.$other->id)
        ->assertForbidden();
});

/*
| PUT /api/v1/users
*/

test('PUT /users обновляет данные пользователя', function () {
    [$user, $token] = createUserWithToken();
    $gender = Gender::orderByDesc('id')->first();

    $this->withToken($token)
        ->putJson('/api/v1/users', [
            'fio' => 'Petrov Petr',
            'email' => 'petrov@petr.kz',
            'birthday' => '2005-01-20',
            'gender_id' => $gender->id,
        ])
        ->assertOk()
        ->assertExactJson(['status' => 'success']);

    $user->refresh();
    expect($user->fio)->toBe('Petrov Petr')
        ->and($user->email)->toBe('petrov@petr.kz')
        ->and($user->birthday->format('Y-m-d'))->toBe('2005-01-20')
        ->and((int) $user->gender_id)->toBe((int) $gender->id);
});

test('PUT /users позволяет оставить свой же email', function () {
    [$user, $token] = createUserWithToken(['email' => 'me@ivan.kz']);

    $this->withToken($token)
        ->putJson('/api/v1/users', [
            'fio' => 'New Name',
            'email' => 'me@ivan.kz',
            'birthday' => '2005-01-20',
            'gender_id' => $user->gender_id,
        ])
        ->assertOk();
});

test('PUT /users возвращает 422 при неверных данных и занятом email', function () {
    [, $token] = createUserWithToken();
    User::factory()->create(['email' => 'busy@ivan.kz']);

    $this->withToken($token)
        ->putJson('/api/v1/users', [
            'fio' => 'P',
            'email' => 'busy@ivan.kz',
            'birthday' => 'не дата',
            'gender_id' => 999999,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fio', 'email', 'birthday', 'gender_id']);
});

test('PUT /users без токена возвращает 401', function () {
    $this->putJson('/api/v1/users', [])->assertUnauthorized();
});

/*
| DELETE /api/v1/users
*/

test('DELETE /users удаляет аккаунт пользователя', function () {
    [$user, $token] = createUserWithToken();

    $this->withToken($token)
        ->deleteJson('/api/v1/users')
        ->assertNoContent();

    $this->assertSoftDeleted('users', ['id' => $user->id]);
    expect($user->tokens()->count())->toBe(0);
});

test('DELETE /users без токена возвращает 401', function () {
    $this->deleteJson('/api/v1/users')->assertUnauthorized();
});
