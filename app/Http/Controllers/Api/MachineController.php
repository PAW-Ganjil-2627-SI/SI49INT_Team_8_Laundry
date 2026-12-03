<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Machine;
use Illuminate\Http\Request;

class MachineController extends Controller
{
    public function index()
    {
        return Machine::all();
    }

    public function show(Machine $machine)
    {
        return $machine;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'machinetype' => 'required|in:Washer,Dryer',
            'brand'       => 'required|string|max:100',
            'capacity'    => 'required|integer|min:1',
            'status'      => 'required|in:0,1',
        ]);

        return response()->json(Machine::create($data), 201);
    }

    // Staff may only change the status; admin may change every field.
    public function update(Request $request, Machine $machine)
    {
        if ($request->user()->hasRole('admin')) {
            $data = $request->validate([
                'machinetype' => 'sometimes|in:Washer,Dryer',
                'brand'       => 'sometimes|string|max:100',
                'capacity'    => 'sometimes|integer|min:1',
                'status'      => 'sometimes|in:0,1',
            ]);
        } else {
            $data = $request->validate(['status' => 'required|in:0,1']);
        }

        $machine->update($data);

        return $machine;
    }

    public function destroy(Machine $machine)
    {
        $machine->delete();
        return response()->noContent();
    }
}
