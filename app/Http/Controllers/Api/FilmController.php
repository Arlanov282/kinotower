<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FilmResource;
use App\Http\Resources\FilmReviewResource;
use App\Models\Film;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FilmController extends Controller
{
    /**
     * Запрос фильмов вместе со страной, жанрами,
     * средним рейтингом и количеством одобренных отзывов.
     */
    private function filmsQuery(): Builder
    {
        return Film::query()
            ->with(['country', 'categories'])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn ($q) => $q->where('is_approved', true)]);
    }

    /**
     * GET /api/v1/films — список с поиском, фильтрами, сортировкой и пагинацией.
     */
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'page' => 'nullable|integer|min:1',
            'size' => 'nullable|integer|min:1',
            'sortBy' => 'nullable|in:name,year,rating',
            'sortDir' => 'nullable|in:asc,desc',
            'category' => 'nullable|integer|min:0',
            'country' => 'nullable|integer|min:0',
            'search' => 'nullable|string|max:150',
        ]);

        $page = (int) ($data['page'] ?? 1);
        $size = (int) ($data['size'] ?? 10);
        $sortBy = $data['sortBy'] ?? 'name';
        $sortDir = $data['sortDir'] ?? 'asc';
        $category = (int) ($data['category'] ?? 0);
        $country = (int) ($data['country'] ?? 0);
        $search = $data['search'] ?? null;

        $query = $this->filmsQuery();

        // Фильтр по жанру (0 — без фильтра)
        if ($category > 0) {
            $query->whereHas('categories', fn ($q) => $q->where('categories.id', $category));
        }

        // Фильтр по стране (0 — без фильтра)
        if ($country > 0) {
            $query->where('country_id', $country);
        }

        // Поиск по названию
        if ($search !== null && $search !== '') {
            $query->where('name', 'like', '%'.$search.'%');
        }

        // Общее количество без учёта страницы
        $total = (clone $query)->count();

        // Сортировка
        $column = match ($sortBy) {
            'year' => 'year_of_issue',
            'rating' => 'ratings_avg_ball',
            default => 'name',
        };
        $query->orderBy($column, $sortDir)->orderBy('id');

        $films = $query->skip(($page - 1) * $size)->take($size)->get();

        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $total,
            'films' => FilmResource::collection($films),
        ]);
    }

    /**
     * GET /api/v1/films/{id} — один фильм.
     */
    public function show(string $id): JsonResponse
    {
        $film = $this->filmsQuery()->find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json(new FilmResource($film));
    }

    /**
     * GET /api/v1/films/{id}/reviews — одобренные отзывы к фильму.
     */
    public function reviews(string $id): JsonResponse
    {
        $film = Film::find($id);

        if (! $film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', true)
            ->whereHas('user')
            ->with('user')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'reviews' => FilmReviewResource::collection($reviews),
        ]);
    }
}
