<?php

namespace App\Services;

use App\Models\LaundryService;
use Illuminate\Support\Facades\DB;

class LaundryServiceService
{
    public function getAllActive(): \Illuminate\Database\Eloquent\Collection
    {
        return LaundryService::where('is_active', true)->orderBy('name')->get();
    }

    public function create(array $data): LaundryService
    {
        DB::beginTransaction();
        try {
            $service = LaundryService::create($data);
            DB::commit();
            return $service;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(LaundryService $service, array $data): LaundryService
    {
        DB::beginTransaction();
        try {
            $service->update($data);
            DB::commit();
            return $service;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function delete(LaundryService $service): void
    {
        $service->delete();
    }
}