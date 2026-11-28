<?php

use App\Models\Gender;
use App\Models\User;

beforeEach(function () {
    createGenders();
    $this->genderId = Gender::value('id');
});

/*
| POST /api/v1/auth/signup
*/

test('POST /auth/signup регистрирует пользователя и возвращает токен', function () {
    $response = $this->postJson('/api/v1/auth/signup', [
        'fio' => 'Ivanov Ivan',
        'email' => 'ivanov@ivan.kz',
        'password' => 'asdf1234',
        'birthday' => '2006-04-15',
        'gender_id' => $this->genderId,
    ]);

    $response->assertCreated()
        ->assertJsonStructure(['status', 'token', 'id', 'fio'])
        ->assertJson(['status' => 'success', 'fio' => 'Ivanov Ivan']);

    $this->assertDatabaseHas('users', ['email' => 'ivanov@ivan.kz', 'fio' => 'Ivanov Ivan']);

    // Выданный токен работает на закрытых эндпоинтах
    $this->withToken($response->json('token'))
        ->getJson('/api/v1/users/'.$response->json('id'))
        ->assertOk();
});

test('POST /auth/signup возвращает 422 при неверных данных', function () {
    $this->postJson('/api/v1/auth/signup', [
        'fio' => 'I',
        'email' => 'not-email',
        'password' => '123',
        'birthday' => 'вчера',
        'gender_id' => 999999,
    ])
        ->assertStatus(422)
        ->assertJson(['status' => 'invalid'])
        ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
});

test('POST /auth/signup возвращает 422 если поля не переданы', function () {
    $this->postJson('/api/v1/auth/signup', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['fio', 'email', 'password', 'birthday', 'gender_id']);
});

test('POST /auth/signup не даёт зарегистрировать занятый email', function () {
    User::factory()->create(['email' => 'ivanov@ivan.kz']);

    $this->postJson('/api/v1/auth/signup', [
        'fio' => 'Ivanov Ivan',
        'email' => 'ivanov@ivan.kz',
        'password' => 'asdf1234',
        'birthday' => '2006-04-15',
        'gender_id' => $this->genderId,
    ])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email']);
});

/*
| POST /api/v1/auth/signin
*/

test('POST /auth/signin возвращает токен при верных данных', function () {
    $user = User::factory()->create([
        'email' => 'ivanov@ivan.kz',
        'password' => 'asdf1234',
    ]);

    $this->postJson('/api/v1/auth/signin', [
        'email' => 'ivanov@ivan.kz',
        'password' => 'asdf1234',
    ])
        ->assertOk()
        ->assertJsonStructure(['status', 'token', 'id', 'fio'])
        ->assertJson(['status' => 'success', 'id' => $user->id, 'fio' => $user->fio]);
});

test('POST /auth/signin возвращает 401 при неверном пароле', function () {
    User::factory()->create(['email' => 'ivanov@ivan.kz', 'password' => 'asdf1234']);

    $this->postJson('/api/v1/auth/signin', [
        'email' => 'ivanov@ivan.kz',
        'password' => 'wrong-password',
    ])
        ->assertUnauthorized()
        ->assertExactJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
});

test('POST /auth/signin возвращает 401 для несуществующего email', function () {
    $this->postJson('/api/v1/auth/signin', [
        'email' => 'nobody@ivan.kz',
        'password' => 'asdf1234',
    ])
        ->assertUnauthorized()
        ->assertJson(['status' => 'invalid', 'message' => 'Wrong email or password']);
});

test('POST /auth/signin возвращает 422 при пустых полях', function () {
    $this->postJson('/api/v1/auth/signin', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'password']);
});

/*
| POST /api/v1/auth/signout
*/

test('POST /auth/signout удаляет текущий токен', function () {
    [$user, $token] = createUserWithToken();

    $this->withToken($token)
        ->postJson('/api/v1/auth/signout')
        ->assertOk()
        ->assertExactJson(['status' => 'success']);

    expect($user->tokens()->count())->toBe(0);

    // Сбрасываем закешированного пользователя и проверяем, что токен больше не работает
    $this->app['auth']->forgetGuards();
    $this->withToken($token)->postJson('/api/v1/auth/signout')->assertUnauthorized();
});

test('Закрытые эндпоинты без токена возвращают 401', function () {
    $this->postJson('/api/v1/auth/signout')->assertUnauthorized();
    $this->getJson('/api/v1/users/1')->assertUnauthorized();
    $this->withToken('wrong-token')->getJson('/api/v1/users/1')->assertUnauthorized();
});
