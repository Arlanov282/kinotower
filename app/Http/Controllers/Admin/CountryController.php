<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CountryController extends Controller
{
    /**
     * Список стран.
     */
    public function index()
    {
        $countries = Country::withCount('films')->orderBy('id')->get();

        return view('admin.countries.index', compact('countries'));
    }

    /**
     * Форма добавления страны.
     */
    public function create()
    {
        return view('admin.countries.form', ['country' => new Country()]);
    }

    /**
     * Сохранение новой страны.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:countries,name'],
        ], [], ['name' => 'Название']);

        Country::create($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна добавлена');
    }

    /**
     * Форма изменения страны.
     */
    public function edit(Country $country)
    {
        return view('admin.countries.form', compact('country'));
    }

    /**
     * Сохранение изменений страны.
     */
    public function update(Request $request, Country $country)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('countries', 'name')->ignore($country->id)],
        ], [], ['name' => 'Название']);

        $country->update($data);

        return redirect()->route('admin.countries.index')->with('success', 'Страна изменена');
    }

    /**
     * Удаление страны.
     */
    public function destroy(Country $country)
    {
        // У фильма страна обязательна, поэтому страну с фильмами удалить нельзя
        if ($country->films()->withTrashed()->exists()) {
            return back()->withErrors('Нельзя удалить страну, к которой привязаны фильмы');
        }

        $country->delete();

        return redirect()->route('admin.countries.index')->with('success', 'Страна удалена');
    }
}
