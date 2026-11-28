<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Данные пользователя (GET /users/{id}).
 * Ожидает reviews_count и ratings_count (withCount).
 */
class UserResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'fio' => $this->fio,
            'email' => $this->email,
            'birthday' => $this->birthday?->format('Y-m-d'),
            'gender' => [
                'id' => $this->gender?->id,
                'name' => $this->gender?->name,
            ],
            'reviewCount' => (int) $this->reviews_count,
            'ratingCount' => (int) $this->ratings_count,
        ];
    }
}
