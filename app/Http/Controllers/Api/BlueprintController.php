<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blueprint;
use Illuminate\Auth\Events\Validated;

class BlueprintController extends Controller
{
    public function index()
    {
        $blueprints = auth()->user()->blueprints()->latest()->get();
    return BlueprintResource::collection(auth()->user()->blueprints()->latest()->get());
}

    public function show(Blueprint $blueprint)
    {
        return new BlueprintResource($blueprint);
    }

    public function store(StoreBlueprintRequest $request)
    {
        $blueprints = auth()->user()->blueprint()->create($request->Validated());
        return (new BlueprintResource($blueprints))
            ->response()
            ->setStatusCode(201);

    }
}