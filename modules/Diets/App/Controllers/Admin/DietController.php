<?php

namespace Modules\Diets\App\Controllers\Admin;

use App\Http\Controllers\Controller;
use Galtsevt\LaravelSeo\App\Facades\Seo;
use Illuminate\Http\RedirectResponse;
use Inertia\Response as InertiaResponse;
use Modules\Diets\App\Models\Diet;
use Modules\Diets\App\Requests\{Diet\StoreRequest, Diet\UpdateRequest};
use Modules\Diets\App\Resources\Admin\DietResource;

class DietController extends Controller
{
    public function __construct()
    {
        Seo::metaData()->setTitle(settings('name', 'diets', 'Рационы питания'));
        Seo::breadcrumbs()->add('Рационы питания', route('admin.diets.index'));
    }
    public function index(): InertiaResponse
    {
        $diets = Diet::all();

        return inertia('Modules/Diets/Index', [
            'diets' => DietResource::collection($diets),
        ]);
    }

    public function show(Diet $diet): InertiaResponse
    {
        Seo::breadcrumbs()->add("Расписание {$diet->title}" , route('admin.diets.show', $diet));

        $diet->load('types.schedules.products');

        return inertia('Modules/Diets/Show', [
            'diet' => DietResource::make($diet),
        ]);
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        Diet::create($request->validated());

        return redirect()->route('admin.diets.index');
    }

    public function update(UpdateRequest $request, Diet $diet): RedirectResponse
    {
        $diet->update($request->validated());

        return redirect()->route('admin.diets.index');
    }

    public function delete(Diet $diet): RedirectResponse
    {
        $diet->delete();

        return redirect()->back();
    }
}
