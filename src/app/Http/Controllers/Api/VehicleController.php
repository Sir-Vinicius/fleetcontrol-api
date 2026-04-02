<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        return response()->json(Vehicle::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plate'     => 'required|string|max:8|unique:vehicles',
            'brand'     => 'required|string|max:50',
            'model'     => 'required|string|max:100',
            'year'      => 'required|integer|min:1900|max:2100',
            'color'     => 'nullable|string|max:30',
            'fuel_type' => 'required|in:gasoline,ethanol,diesel,flex,electric',
            'status'    => 'in:active,inactive,maintenance',
            'mileage'   => 'integer|min:0',
            'chassis'   => 'nullable|string|size:17|unique:vehicles',
            'renavam'   => 'nullable|string|size:11|unique:vehicles',
        ]);

        $vehicle = Vehicle::create($data);

        return response()->json($vehicle, 201);
    }

    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle);
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'plate'     => 'string|max:8|unique:vehicles,plate,' . $vehicle->id,
            'brand'     => 'string|max:50',
            'model'     => 'string|max:100',
            'year'      => 'integer|min:1900|max:2100',
            'color'     => 'nullable|string|max:30',
            'fuel_type' => 'in:gasoline,ethanol,diesel,flex,electric',
            'status'    => 'in:active,inactive,maintenance',
            'mileage'   => 'integer|min:0',
            'chassis'   => 'nullable|string|size:17|unique:vehicles,chassis,' . $vehicle->id,
            'renavam'   => 'nullable|string|size:11|unique:vehicles,renavam,' . $vehicle->id,
        ]);

        $vehicle->update($data);

        return response()->json($vehicle);
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();

        return response()->json(null, 204);
    }
}