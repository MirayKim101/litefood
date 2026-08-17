<?php

namespace Modules\Diets\App\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Modules\Shop\App\Resources\ShopProductResource;


class DietScheduleResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'diet_type_id' => $this->diet_type_id,
            'diet_id' => $this->whenLoaded('type', fn() => $this->type->diet_id),
            'week_number' => $this->week_number,
            'day_of_week' => $this->day_of_week,
            'day_name' => $this->day_name,
            'products' => ShopProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
