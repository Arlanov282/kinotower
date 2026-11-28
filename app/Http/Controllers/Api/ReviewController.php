<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserReviewResource;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ReviewController extends Controller
{
    use ChecksUserAccess;

    /**
     * GET /api/v1/users/{user-id}/reviews — все отзывы пользователя.
     */
    public function index(Request $request, string $userId): JsonResponse
    {
        if ($error = $this->checkUser($request, $userId)) {
            return $error;
        }

        $reviews = Review::with('film')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'reviews' => UserReviewResource::collection($reviews),
        ]);
    }

    /**
     * POST /api/v1/users/{user-id}/reviews — новый отзыв (ждёт одобрения).
     */
    public function store(Request $request, string $userId): JsonResponse
    {
        if ($error = $this->checkUser($request, $userId)) {
            return $error;
        }

        $data = $request->validate([
            'film_id' => 'required|integer|exists:films,id,deleted_at,NULL',
            'message' => 'required|string|min:4|max:1024',
        ]);

        $review = Review::create([
            'film_id' => $data['film_id'],
            'user_id' => $userId,
            'message' => $data['message'],
            'is_approved' => false,
        ]);

        $review->load('film');

        return response()->json(new UserReviewResource($review), 201);
    }

    /**
     * DELETE /api/v1/users/{user-id}/reviews/{id} — удаление своего отзыва.
     */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        if ($error = $this->checkUser($request, $userId)) {
            return $error;
        }

        $review = Review::where('user_id', $userId)->find($id);

        if (! $review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }
}
