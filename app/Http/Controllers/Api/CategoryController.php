<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * GET /api/v1/categories — жанры с родителем и количеством фильмов.
     */
    public function index(): JsonResponse
    {
        $categories = Category::with('parent')
            ->withCount('films')
            ->orderBy('id')
            ->get();

        return response()->json([
            'categories' => CategoryResource::collection($categories),
        ]);
    }
}
