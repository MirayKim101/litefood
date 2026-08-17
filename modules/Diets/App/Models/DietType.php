<?php

namespace Modules\Diets\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Kontur\Dashboard\App\Traits\HasActiveScope;
use Kontur\Dashboard\App\Traits\HasSortOrder;

class DietType extends Model
{
    use HasActiveScope, HasSortOrder;

    protected $fillable = [
        'title',
        'is_active',
        'sort_order',
        'price_five',
        'price_seven',
        'price_twenty',
        'price_twenty_eight',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price_five' => 'integer',
        'price_seven' => 'integer',
        'price_twenty' => 'integer',
        'price_twenty_eight' => 'integer',
    ];

    public function diet(): BelongsTo
    {
        return $this->belongsTo(Diet::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DietSchedule::class);
    }
}
