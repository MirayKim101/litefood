<?php

namespace Kontur\Dashboard\App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasSortOrder
{
    protected static function bootHasSortOrder()
    {
        static::addGlobalScope('defaultOrder', function (Builder $builder) {
            $builder->orderBy('sort_order');
        });
    }
}
