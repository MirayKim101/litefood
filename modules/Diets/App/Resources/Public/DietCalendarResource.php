<?php

namespace Modules\Diets\App\Resources\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;


class DietCalendarResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $today = now();
        $weeks = [];
        $startOfWeek = $today->copy()->startOfWeek();

        for ($week = 1; $week <= 4; $week++) {
            $days = [];
            for ($day = 1; $day <= 7; $day++) {
                $date = $startOfWeek->copy()->addWeeks($week - 1)->addDays($day - 1);

                $days[] = [
                    'week_number' => $week,
                    'day_of_week' => $date->dayOfWeekIso,
                    'day_name' => $date->locale('ru')->dayName,
                    'day_name_short' => $date->locale('ru')->isoFormat('dd'),
                    'date' => $date->toDateString(),
                    'date_human' => $date->format('d.m'),
                    'today' => $date->isSameDay($today),
                    'products' => [],
                ];
            }
            $weeks[] = [
                'week_number' => $week,
                'days' => $days,
            ];
        }

        foreach ($this->whenLoaded('schedules') as $schedule) {
            foreach ($weeks as &$week) {
                if ($week['week_number'] === $schedule->week_number) {
                    foreach ($week['days'] as &$day) {
                        if ($day['day_of_week'] === $schedule->day_of_week) {
                            $day['products'] = ShopProductResource::collection($schedule->products);
                        }
                    }
                }
            }
        }

        return DietWeekResource::collection($weeks)->toArray($request);
    }
}
