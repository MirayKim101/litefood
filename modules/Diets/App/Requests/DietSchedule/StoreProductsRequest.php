<?php

namespace Modules\Diets\App\Requests\DietSchedule;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'week_number' => 'required',
            'day_of_week' => 'required',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:shop_products,id',
            'products.*.sort_order' => 'nullable|integer',
        ];
    }
}
