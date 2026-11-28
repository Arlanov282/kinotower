<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/**
 * Фильм для GET /films и GET /films/{id}.
 * Ожидает, что у модели загружены country, categories,
 * ratings_avg_ball (withAvg) и reviews_count (withCount).
 */
class FilmResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration' => (int) $this->duration,
            'year_of_issue' => (int) $this->year_of_issue,
            'age' => (int) $this->age,
            'link_img' => $this->link_img,
            'link_kinopoisk' => $this->link_kinopoisk,
            'link_video' => $this->link_video,
            'created_at' => $this->isoDate($this->created_at),
            'country' => [
                'id' => $this->country?->id,
                'name' => $this->country?->name,
            ],
            'categories' => $this->categories->map(fn ($category) => [
                'id' => $category->id,
                'name' => $category->name,
            ])->values(),
            'ratingAvg' => round((float) $this->ratings_avg_ball, 1),
            'reviewCount' => (int) $this->reviews_count,
        ];
    }
}
