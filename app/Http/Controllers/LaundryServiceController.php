<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaundryServiceRequest;
use App\Http\Requests\UpdateLaundryServiceRequest;
use App\Services\LaundryServiceService;
use Illuminate\Http\Request;

class LaundryServiceController extends Controller
{
    public function __construct(private LaundryServiceService $serviceService) {}

    public function index(Request $request)
    {
        $services = $this->serviceService->getAllActive();
        return response()->json($services);
    }

    public function store(StoreLaundryServiceRequest $request)
    {
        $service = $this->serviceService->create($request->validated());
        return response()->json($service, 201);
    }

    public function show($id)
    {
        $service = \App\Models\LaundryService::findOrFail($id);
        return response()->json($service);
    }

    public function update(UpdateLaundryServiceRequest $request, $id)
    {
        $service = \App\Models\LaundryService::findOrFail($id);
        $service = $this->serviceService->update($service, $request->validated());
        return response()->json($service);
    }

    public function destroy($id)
    {
        $service = \App\Models\LaundryService::findOrFail($id);
        $this->serviceService->delete($service);
        return response()->json(null, 204);
    }
}