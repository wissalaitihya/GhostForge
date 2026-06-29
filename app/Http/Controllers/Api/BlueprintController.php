<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Blueprint;
use App\Http\Resources\BlueprintResource;
use App\Http\Requests\StoreBlueprintRequest;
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
        $blueprints = auth()->user()->blueprints()->create($request->Validated());
        return (new BlueprintResource($blueprints))
            ->response()
            ->setStatusCode(201);

    }
}