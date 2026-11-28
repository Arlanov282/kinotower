<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

class GenderController extends Controller
{
    /**
     * GET /api/v1/genders — список полов.
     */
    public function index(): JsonResponse
    {
        $genders = Gender::orderBy('id')->get(['id', 'name']);

        return response()->json(['genders' => $genders]);
    }
}
