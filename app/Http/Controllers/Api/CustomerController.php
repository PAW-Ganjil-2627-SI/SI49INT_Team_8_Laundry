<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    private function rules(bool $partial = false): array
    {
        $req = $partial ? 'sometimes' : 'required';

        return [
            'nama'    => [$req, 'string', 'max:100'],
            'telepon' => [$req, 'string', 'max:20'],
            'alamat'  => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function index()
    {
        return Customer::all();
    }

    public function show(Customer $customer)
    {
        return $customer;
    }

    public function store(Request $request)
    {
        return response()->json(Customer::create($request->validate($this->rules())), 201);
    }

    public function update(Request $request, Customer $customer)
    {
        $customer->update($request->validate($this->rules(true)));
        return $customer;
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return response()->noContent();
    }
}
