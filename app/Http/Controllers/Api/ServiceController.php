<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        return Service::all();
    }

    public function show(Service $service)
    {
        return $service;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'package_type'  => 'required|string|max:255',
            'price'         => 'required|numeric|min:0',
            'time_estimate' => 'required|string|max:255',
        ]);

        $last = Service::latest('id')->first();
        $data['serial_number'] = 'LND-' . str_pad(($last ? $last->id : 0) + 1, 3, '0', STR_PAD_LEFT);

        return response()->json(Service::create($data), 201);
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'package_type'  => 'sometimes|string|max:255',
            'price'         => 'sometimes|numeric|min:0',
            'time_estimate' => 'sometimes|string|max:255',
        ]);

        $service->update($data);

        return $service;
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return response()->noContent();
    }
}
