<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;

class CustomerService
{
    public function getAllActive(): \Illuminate\Database\Eloquent\Collection
    {
        return Customer::where('is_active', true)->orderBy('name')->get();
    }

    public function create(array $data): Customer
    {
        DB::beginTransaction();
        try {
            $customer = Customer::create($data);
            DB::commit();
            return $customer;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(Customer $customer, array $data): Customer
    {
        DB::beginTransaction();
        try {
            $customer->update($data);
            DB::commit();
            return $customer;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(Customer $customer): void
    {
        $customer->delete();
    }
}