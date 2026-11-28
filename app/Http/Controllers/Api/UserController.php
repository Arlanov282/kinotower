<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * GET /api/v1/users/{id} — данные пользователя (только свои).
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = User::with('gender')->withCount(['reviews', 'ratings'])->find($id);

        if (! $user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ((int) $user->id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        return response()->json(new UserResource($user));
    }

    /**
     * PUT /api/v1/users — обновление своих данных.
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'fio' => 'required|string|min:2|max:150',
            'email' => [
                'required', 'email', 'min:4', 'max:50',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'birthday' => 'required|date',
            'gender_id' => 'required|integer|exists:genders,id',
        ]);

        $user->update($data);

        return response()->json(['status' => 'success']);
    }

    /**
     * DELETE /api/v1/users — удаление своего аккаунта.
     */
    public function destroy(Request $request): Response
    {
        $user = $request->user();

        // Удаляем все токены, затем сам аккаунт (soft delete)
        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}
