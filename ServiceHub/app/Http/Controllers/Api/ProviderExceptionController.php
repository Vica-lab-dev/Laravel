<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProviderException;
use App\Models\ProviderException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ProviderExceptionController extends Controller
{
    public function index()
    {
        Gate::authorize("viewAny", ProviderException::class);

        $providerExceptions = ProviderException::all();

        return response()->json($providerExceptions);
    }

    public function show(ProviderException $providerException)
    {
        Gate::authorize("view", $providerException);

        return response()->json($providerException);
    }

    public function store(StoreProviderException $request)
    {
        Gate::authorize("create", ProviderException::class);

        $data = $request->validated();

        $providerException = $request->user()->provider->providerExceptions()->create($data);

        return response()->json([
            "message" => "ProviderException created",
            "providerException" => $providerException,
        ]);
    }

    public function destroy(ProviderException $providerException)
    {
        Gate::authorize("delete", $providerException);

        $providerException->delete();

        return response()->noContent();
    }
}
