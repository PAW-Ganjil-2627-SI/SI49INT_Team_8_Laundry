<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        return Material::orderByDesc('id')->get();
    }

    public function show(Material $material)
    {
        return $material;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'brand'    => 'required|string|max:100',
            'category' => 'required|in:Fragrance,Detergent,Softener',
            'supplier' => 'required|string|max:100',
            'unit'     => 'required|string|max:50',
            'stock'    => 'required|integer|min:0',
            'status'   => 'required|in:Still Available,Need Order',
        ]);

        return response()->json(Material::create($data), 201);
    }

    // Staff and admin update stock and status.
    public function update(Request $request, Material $material)
    {
        $data = $request->validate([
            'stock'  => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:Still Available,Need Order',
        ]);

        $material->update($data);

        return $material;
    }

    public function destroy(Material $material)
    {
        $material->delete();
        return response()->noContent();
    }
}
