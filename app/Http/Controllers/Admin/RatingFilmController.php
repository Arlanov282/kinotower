<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\Request;

class RatingFilmController extends Controller
{
    /**
     * Список всех оценок или оценок выбранного фильма (?film_id=).
     */
    public function index(Request $request)
    {
        $film = $request->filled('film_id') ? Film::findOrFail($request->film_id) : null;

        $ratings = Rating::with(['film', 'user'])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.ratings.index', [
            'ratings' => $ratings,
            'film' => $film,
            'films' => Film::orderBy('name')->get(['id', 'name']),
            'average' => $film?->ratings()->avg('ball'),
        ]);
    }

    /**
     * Удаление оценки.
     */
    public function destroy(Rating $rating)
    {
        $rating->delete();

        return back()->with('success', 'Оценка удалена');
    }
}
