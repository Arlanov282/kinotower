<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Film;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Жанры выбранного фильма (таблица category_films).
 * Маршруты: /admin/films/{film}/categories
 */
class CategoryFilmController extends Controller
{
    /**
     * Список жанров фильма.
     */
    public function index(Film $film)
    {
        $film->load('categories.parent');

        return view('admin.film-categories.index', compact('film'));
    }

    /**
     * Форма добавления жанра к фильму.
     */
    public function create(Film $film)
    {
        // только жанры, которых у фильма ещё нет
        $categories = Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('admin.film-categories.create', compact('film', 'categories'));
    }

    /**
     * Добавление жанра к фильму.
     */
    public function store(Request $request, Film $film)
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::unique('category_films')->where('film_id', $film->id),
            ],
        ], [
            'category_id.unique' => 'У фильма уже есть этот жанр',
        ], ['category_id' => 'Жанр']);

        $film->categories()->attach($data['category_id']);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр добавлен к фильму');
    }

    /**
     * Удаление жанра у фильма.
     */
    public function destroy(Film $film, Category $category)
    {
        $film->categories()->detach($category->id);

        return redirect()->route('admin.films.categories.index', $film)->with('success', 'Жанр «'.$category->name.'» удалён у фильма');
    }
}
