<?php

namespace App\Http\Controllers;

use App\Models\Availabilities;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAvailabilityRequest;
use App\Http\Requests\UpdateAvailabilityRequest;

class AvailabilitiesController extends Controller
{
    public function index()
    {
        return Availabilities::all();
    }

    public function create()
    {
        //
    }

    public function store(StoreAvailabilityRequest $request)
    {
        $availabilities = Availabilities::create($request->validated());

        return response()->json($availabilities, 201);
    }

    public function show(Availabilities $availabilities)
    {
        //
    }

    public function edit(Availabilities $availabilities)
    {
        //
    }

    public function update(UpdateAvailabilityRequest $request, $id)
    {
        $availabilities = Availabilities::findOrFail($id);
        $availabilities->update($request->validated());

        return response()->json($availabilities, 200);
    }

    public function destroy($id)
    {
        Availabilities::destroy($id);

        return response()->json(null, 204);
    }
}
