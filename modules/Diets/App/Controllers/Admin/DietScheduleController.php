<?php

namespace Modules\Diets\App\Controllers\Admin;

use App\Http\Controllers\Controller;
use Galtsevt\LaravelSeo\App\Facades\Seo;
use Inertia\Response as InertiaResponse;
use Modules\Diets\App\Models\{Diet, DietSchedule, DietType};
use Modules\Diets\App\Requests\DietSchedule\StoreProductsRequest;
use Modules\Diets\App\Resources\Admin\DietScheduleResource;
use Modules\Shop\App\Models\ShopProduct;
use Modules\Shop\App\Resources\ShopProductResource;

class DietScheduleController extends Controller
{
    public function show(Diet $diet, DietType $type, int $week, int $day): InertiaResponse
    {
        $schedule = $this->getOrCreateSchedule($type, $week, $day);
        $allProducts = ShopProduct::all();

        $this->setSeoAndBreadcrumbs($diet, $type, $schedule, $week);

        return inertia('Modules/Diets/ScheduleShow', [
            'schedule'    => DietScheduleResource::make($schedule),
            'allProducts' => ShopProductResource::collection($allProducts),
        ]);
    }

    public function updateProducts(StoreProductsRequest $request, Diet $diet, DietType $type)
    {
        $validated = $request->validated();
        $schedule = $this->getOrCreateSchedule($type, $validated['week_number'], $validated['day_of_week']);

        $syncData = collect($validated['products'])->mapWithKeys(fn($p) => [
            $p['id'] => ['sort_order' => $p['sort_order'] ?? 0]
        ])->toArray();

        $schedule->products()->sync($syncData);

        return redirect()->back();
    }

    private function getOrCreateSchedule(DietType $type, int $week, int $day): DietSchedule
    {
        return $type->schedules()
            ->ofDay($week, $day)
            ->with('products', 'type')
            ->firstOr(function () use ($type, $week, $day) {
                $schedule = $type->schedules()->create([
                    'diet_type_id' => $type->id,
                    'week_number'  => $week,
                    'day_of_week'  => $day,
                ]);
                $schedule->load('products', 'type');
                return $schedule;
            });
    }

    private function setSeoAndBreadcrumbs(Diet $diet, DietType $type, DietSchedule $schedule, int $week): void
    {
        Seo::metaData()->setTitle("Неделя $week - {$schedule->day_name}");
        Seo::breadcrumbs()->add('Рационы питания', route('admin.diets.index'));
        Seo::breadcrumbs()->add("Расписание {$diet->title}", route('admin.diets.show', $diet));
        Seo::breadcrumbs()->add(
            "Неделя $week - {$schedule->day_name}",
            route('admin.diets.types.schedules.show', [$diet, $type, $week, $schedule->day_of_week])
        );
    }
}
