<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Общая проверка для адресов /users/{user-id}/...:
 * пользователь должен существовать (иначе 404)
 * и это должен быть сам авторизованный пользователь (иначе 403).
 */
trait ChecksUserAccess
{
    /**
     * Возвращает JSON-ответ с ошибкой или null, если всё в порядке.
     */
    protected function checkUser(Request $request, string $userId): ?JsonResponse
    {
        $user = User::find($userId);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ((int) $user->id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        return null;
    }
}
