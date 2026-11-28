<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Country;
use Illuminate\Http\JsonResponse;

class CountryController extends Controller
{
    /**
     * GET /api/v1/countries — страны с количеством фильмов.
     */
    public function index(): JsonResponse
    {
        $countries = Country::withCount('films')
            ->orderBy('id')
            ->get()
            ->map(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
                'filmCount' => (int) $country->films_count,
            ]);

        return response()->json(['countries' => $countries]);
    }
}
