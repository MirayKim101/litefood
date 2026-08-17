<?php

namespace Kontur\Dashboard\App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasActiveScope
{
    public function scopeActive(Builder $query): Builder
    {
        $column = property_exists($this, 'activeColumn') ? $this->activeColumn : 'is_active';
        return $query->where($column, true);
    }
}
