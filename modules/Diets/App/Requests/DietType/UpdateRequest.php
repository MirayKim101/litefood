<?php

namespace Modules\Diets\App\Requests\DietType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'string|max:250|required',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
            'price_five' => 'integer',
            'price_seven' => 'integer',
            'price_twenty' => 'integer',
            'price_twenty_eight' => 'integer',
        ];
    }
}
