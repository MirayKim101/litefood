<?php

namespace Modules\Diets\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Modules\Shop\App\Models\ShopProduct;

class DietSchedule extends Model
{
    protected $fillable = [
        'diet_type_id',
        'week_number',
        'day_of_week',
    ];

    protected $appends = ['day_name'];

    public function type(): BelongsTo
    {
        return $this->belongsTo(DietType::class, 'diet_type_id');
    }

    public function products()
    {
        return $this->belongsToMany(ShopProduct::class)
            ->withPivot('sort_order')
            ->withTimestamps()
            ->orderByPivot('sort_order');
    }

    public function getDayNameAttribute(): string
    {
        $days = [
            1 => 'Понедельник',
            2 => 'Вторник',
            3 => 'Среда',
            4 => 'Четверг',
            5 => 'Пятница',
            6 => 'Суббота',
            7 => 'Воскресенье',
        ];

        return $days[$this->day_of_week] ?? 'Неизвестно';
    }

    public function scopeOfDay($query, int $week, int $day)
    {
        return $query->where('week_number', $week)
            ->where('day_of_week', $day);
    }
}
