<?php

namespace Modules\Diets\App\Requests\Diet;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'string|max:250|required',
            'sub_title' => 'string|max:250',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
