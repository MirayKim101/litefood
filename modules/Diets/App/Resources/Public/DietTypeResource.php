<?php

namespace Modules\Diets\App\Resources\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class DietTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'calendar' => DietCalendarResource::make($this),
            'prices' => [
                'price_five' => $this->price_five,
                'price_seven' => $this->price_seven,
                'price_twenty' => $this->price_twenty,
                'price_twenty_eight' => $this->price_twenty_eight,
            ]
        ];
    }
}

