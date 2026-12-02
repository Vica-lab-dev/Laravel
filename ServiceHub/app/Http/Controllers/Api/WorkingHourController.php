<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWorkingHourRequest;
use App\Models\WorkingHour;
use App\Policies\WorkingHourPolicy;
use Illuminate\Support\Facades\Gate;

class WorkingHourController extends Controller
{
    public function index()
    {
        Gate::authorize("viewAny", WorkingHour::class);

        $workingHours = WorkingHour::all();

        return response()->json($workingHours);
    }

    public function show(WorkingHour $workingHour)
    {
        Gate::authorize("view", $workingHour);

        return response()->json($workingHour);
    }

    public function store(StoreWorkingHourRequest $request)
    {
        Gate::authorize("create", WorkingHour::class);

        $data = $request->validated();

        $workingHour = $request->user()->provider->workingHours()->create($data);

        return response()->json($workingHour,201);
    }

    public function update(WorkingHour $workingHour, StoreWorkingHourRequest $request)
    {
        Gate::authorize("update", $workingHour);


    }
}
