<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Оценка пользователя (POST/GET /users/{user-id}/ratings).
 * В БД поле называется ball, в ответе — score.
 */
class UserRatingResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'film' => [
                'id' => $this->film?->id,
                'name' => $this->film?->name,
            ],
            'score' => (int) $this->ball,
            'created_at' => $this->isoDate($this->created_at),
        ];
    }
}
