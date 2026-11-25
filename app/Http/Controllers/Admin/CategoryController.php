<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Список жанров.
     */
    public function index()
    {
        $categories = Category::with('parent')->withCount('films')->orderBy('id')->get();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Форма добавления жанра.
     */
    public function create()
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Сохранение нового жанра.
     */
    public function store(Request $request)
    {
        Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр добавлен');
    }

    /**
     * Форма изменения жанра.
     */
    public function edit(Category $category)
    {
        return view('admin.categories.form', [
            'category' => $category,
            // родителем не может быть сам жанр
            'parents' => Category::where('id', '!=', $category->id)->orderBy('name')->get(),
        ]);
    }

    /**
     * Сохранение изменений жанра.
     */
    public function update(Request $request, Category $category)
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')->with('success', 'Жанр изменён');
    }

    /**
     * Удаление жанра (мягкое удаление).
     */
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Жанр удалён');
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => [
                'nullable',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn([$category?->id]),
            ],
        ], [], ['name' => 'Название', 'parent_id' => 'Родительский жанр']);
    }
}
