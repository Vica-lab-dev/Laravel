<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
}
