<?php

namespace Modules\Diets\App\Resources\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class DietResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'sub_title' => $this->sub_title,
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'types' => DietTypeResource::collection($this->whenLoaded('types')),
        ];
    }
}
