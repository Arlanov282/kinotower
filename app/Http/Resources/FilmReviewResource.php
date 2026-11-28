<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Отзыв в списке отзывов фильма (GET /films/{id}/reviews).
 */
class FilmReviewResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user?->id,
                'fio' => $this->user?->fio,
            ],
            'message' => $this->message,
            'created_at' => $this->isoDate($this->created_at),
        ];
    }
}
