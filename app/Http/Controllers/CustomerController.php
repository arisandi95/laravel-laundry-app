<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(private CustomerService $customerService) {}

    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = $this->customerService->getAllActive();

        if ($search) {
            $query = $query->filter(function ($customer) use ($search) {
                return stripos($customer->name, $search) !== false ||
                       stripos($customer->phone, $search) !== false ||
                       stripos($customer->email ?? '', $search) !== false;
            });
        }

        return response()->json($query);
    }

    public function store(StoreCustomerRequest $request)
    {
        $customer = $this->customerService->create($request->validated());
        return response()->json($customer, 201);
    }

    public function show($id)
    {
        $customer = \App\Models\Customer::findOrFail($id);
        return response()->json($customer);
    }

    public function update(UpdateCustomerRequest $request, $id)
    {
        $customer = \App\Models\Customer::findOrFail($id);
        $customer = $this->customerService->update($customer, $request->validated());
        return response()->json($customer);
    }

    public function destroy($id)
    {
        $customer = \App\Models\Customer::findOrFail($id);
        $this->customerService->delete($customer);
        return response()->json(null, 204);
    }
}