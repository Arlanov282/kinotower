<?php

namespace App\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

/**
 * Базовый ресурс API: без обёртки "data" и с датами в формате ISO-8601
 * как в спецификации: 2023-01-31T21:59:35.000Z
 */
abstract class ApiResource extends JsonResource
{
    public static $wrap = null;

    protected function isoDate(?DateTimeInterface $date): ?string
    {
        return $date ? Carbon::instance($date)->utc()->format('Y-m-d\TH:i:s.v\Z') : null;
    }
}
