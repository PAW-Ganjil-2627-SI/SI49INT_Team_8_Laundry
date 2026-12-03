<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

// Customer Data module (originally by Rasya, stored in the session).
// Now stored in the `customers` table so the REST API and the web page share the same data.
class PelangganController extends Controller
{
    private function rules(): array
    {
        return [
            'nama'    => ['required', 'string', 'max:100'],
            'telepon' => ['required', 'string', 'max:20'],
            'alamat'  => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function index(): View
    {
        return view('pelanggan.index', ['pelanggan' => Customer::orderBy('id')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Customer::create($request->validate($this->rules()));

        return redirect()->route('pelanggan.index')->with('success', 'Customer added.');
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validate($this->rules()));

        return redirect()->route('pelanggan.index')->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()->route('pelanggan.index')->with('success', 'Customer deleted.');
    }
}
