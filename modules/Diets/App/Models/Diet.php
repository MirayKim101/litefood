<?php

namespace Modules\Diets\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Kontur\Dashboard\App\Traits\HasActiveScope;
use Kontur\Dashboard\App\Traits\HasSortOrder;

class Diet extends Model
{
    use HasActiveScope, HasSortOrder;

    protected $fillable = [
        'title',
        'sub_title',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function types(): HasMany
    {
        return $this->hasMany(DietType::class);
    }
}
