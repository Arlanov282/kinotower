<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class CategoryResource extends ApiResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'parentCategory' => $this->parent ? [
                'id' => $this->parent->id,
                'name' => $this->parent->name,
            ] : null,
            'filmCount' => (int) $this->films_count,
        ];
    }
}
