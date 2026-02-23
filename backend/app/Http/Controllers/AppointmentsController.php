<?php

namespace App\Http\Controllers;

use App\Models\Appointments;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAppointmentsRequest;

class AppointmentsController extends Controller
{
    public function index()
    {
        Appointments::all();
    }

    public function create()
    {
        //
    }

    public function store(StoreAppointmentsRequest $request)
    {
        $appointments = Appointments::create($request->validated());

        return response()->json($request, 201);
    }

    public function show(Appointments $appointments)
    {
        //
    }

    public function edit(Appointments $appointments)
    {
        //
    }

    public function update(UpdateAppointmentsRequest $request, $id)
    {
        $appointments = Appointments::findOrFail($id);
        $appointments->update($request->validated());

        return response()->json($request, 200);
    }

    public function destroy(Appointments $appointments)
    {
        Appointments::destroy($id);

        return response()->json(null, 204);
    }
}
