<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewFilmController extends Controller
{
    /**
     * Список всех отзывов или отзывов выбранного фильма (?film_id=).
     */
    public function index(Request $request)
    {
        $film = $request->filled('film_id') ? Film::findOrFail($request->film_id) : null;

        $reviews = Review::with(['film', 'user'])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->orderBy('is_approved') // сначала неодобренные
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'film' => $film,
            'films' => Film::orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Одобрение отзыва (повторное нажатие снимает одобрение).
     */
    public function approved(Review $review)
    {
        $review->update(['is_approved' => ! $review->is_approved]);

        return back()->with('success', $review->is_approved ? 'Отзыв одобрен' : 'Одобрение снято');
    }

    /**
     * Удаление отзыва (мягкое удаление).
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return back()->with('success', 'Отзыв удалён');
    }
}
