<?php

namespace Modules\Diets\App\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Diets\App\Models\{Diet, DietType};
use Inertia\Inertia;
use Modules\Diets\App\Requests\DietType\{StoreRequest, UpdateRequest};
use Symfony\Component\HttpFoundation\Response;

class DietTypeController extends Controller
{
    public function store(StoreRequest $request, Diet $diet): Response
    {
        $diet->types()->create($request->validated());

        return Inertia::location(route('admin.diets.show', $diet->id));
    }

    public function update(UpdateRequest $request, Diet $diet, DietType $type): Response
    {
        $type->update($request->validated());

        return Inertia::location(route('admin.diets.show', $diet->id));
    }

    public function delete(Diet $diet, DietType $type): Response
    {
        $type->delete();

        return Inertia::location(route('admin.diets.show', $diet->id));
    }
}
