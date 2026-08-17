<?php

namespace Modules\Diets\App\Resources\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class DietDayResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'week_number' => $this['week_number'],
            'day_of_week' => $this['day_of_week'],
            'day_name' => $this['day_name'],
            'day_name_short' => $this['day_name_short'],
            'date' => $this['date'],
            'date_human' => $this['date_human'],
            'today' => $this['today'],
            'products' => $this['products'],
        ];
    }
}
