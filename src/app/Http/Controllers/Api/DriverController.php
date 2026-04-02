<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use Illuminate\Http\Request;

class DriverController extends Controller
{
    public function index()
    {
        return response()->json(Driver::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'cpf'          => 'required|string|size:11|unique:drivers',
            'cnh_number'   => 'required|string|size:11|unique:drivers',
            'cnh_category' => 'required|in:A,B,C,D,E,AB,AC,AD,AE',
            'cnh_expiry'   => 'required|date',
            'birthdate'    => 'required|date',
            'phone'        => 'required|string|max:11',
            'email'        => 'nullable|email|unique:drivers',
            'status'       => 'in:active,inactive,suspended',
        ]);

        $driver = Driver::create($data);

        return response()->json($driver, 201);
    }

    public function show(Driver $driver)
    {
        return response()->json($driver);
    }

    public function update(Request $request, Driver $driver)
    {
        $data = $request->validate([
            'name'         => 'string|max:100',
            'cpf'          => 'string|size:11|unique:drivers,cpf,' . $driver->id,
            'cnh_number'   => 'string|size:11|unique:drivers,cnh_number,' . $driver->id,
            'cnh_category' => 'in:A,B,C,D,E,AB,AC,AD,AE',
            'cnh_expiry'   => 'date',
            'birthdate'    => 'date',
            'phone'        => 'string|max:11',
            'email'        => 'nullable|email|unique:drivers,email,' . $driver->id,
            'status'       => 'in:active,inactive,suspended',
        ]);

        $driver->update($data);

        return response()->json($driver);
    }

    public function destroy(Driver $driver)
    {
        $driver->delete();

        return response()->json(null, 204);
    }
}