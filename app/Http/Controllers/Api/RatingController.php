<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserRatingResource;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class RatingController extends Controller
{
    use ChecksUserAccess;

    /**
     * GET /api/v1/users/{user-id}/ratings — все оценки пользователя.
     */
    public function index(Request $request, string $userId): JsonResponse
    {
        if ($error = $this->checkUser($request, $userId)) {
            return $error;
        }

        $ratings = Rating::with('film')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'ratings' => UserRatingResource::collection($ratings),
        ]);
    }

    /**
     * POST /api/v1/users/{user-id}/ratings — оценка фильма (одна на фильм).
     */
    public function store(Request $request, string $userId): JsonResponse
    {
        if ($error = $this->checkUser($request, $userId)) {
            return $error;
        }

        $data = $request->validate([
            'film_id' => 'required|integer|exists:films,id,deleted_at,NULL',
            'ball' => 'required|integer|min:1|max:5',
        ]);

        // Пользователь уже оценил этот фильм
        $exists = Rating::where('user_id', $userId)
            ->where('film_id', $data['film_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = Rating::create([
            'film_id' => $data['film_id'],
            'user_id' => $userId,
            'ball' => $data['ball'],
        ]);

        $rating->load('film');

        return response()->json(new UserRatingResource($rating), 201);
    }

    /**
     * DELETE /api/v1/users/{user-id}/ratings/{id} — удаление своей оценки.
     */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        if ($error = $this->checkUser($request, $userId)) {
            return $error;
        }

        $rating = Rating::where('user_id', $userId)->find($id);

        if (! $rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent();
    }
}
