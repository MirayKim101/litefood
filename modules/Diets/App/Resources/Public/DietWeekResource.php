<?php

namespace Modules\Diets\App\Resources\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class DietWeekResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'week_number' => $this['week_number'],
            'days' => DietDayResource::collection($this['days']),
        ];
    }
}
