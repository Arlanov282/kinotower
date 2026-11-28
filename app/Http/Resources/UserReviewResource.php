<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Отзыв пользователя (POST/GET /users/{user-id}/reviews).
 */
class UserReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => [
                'id' => $this->film?->id,
                'name' => $this->film?->name,
            ],
            'message' => $this->message,
            'is_approved' => (int) $this->is_approved,
            'created_at' => $this->isoDate($this->created_at),
        ];
    }
}
