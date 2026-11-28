<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/signup — регистрация, возвращает токен.
     */
    public function signup(Request $request): JsonResponse
    {
        $data = $request->validate([
            'fio' => 'required|string|min:2|max:150',
            'email' => 'required|email|min:4|max:50|unique:users,email',
            'password' => 'required|string|min:6|max:65536',
            'birthday' => 'required|date',
            'gender_id' => 'required|integer|exists:genders,id',
        ]);

        // Пароль хешируется кастом 'hashed' в модели User
        $user = User::create($data);

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'id' => $user->id,
            'fio' => $user->fio,
        ], 201);
    }

    /**
     * POST /api/v1/auth/signin — вход по email и паролю.
     */
    public function signin(Request $request): JsonResponse
    {
        $data = $request->validate([
            'email' => 'required|email|min:4|max:50',
            'password' => 'required|string|min:6|max:65536',
        ]);

        // Удалённые (soft delete) пользователи сюда не попадут
        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'id' => $user->id,
            'fio' => $user->fio,
        ]);
    }

    /**
     * POST /api/v1/auth/signout — удаляет текущий токен.
     */
    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }
}
