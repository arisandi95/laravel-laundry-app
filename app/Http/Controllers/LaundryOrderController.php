<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLaundryOrderRequest;
use App\Http\Requests\UpdateLaundryOrderRequest;
use App\Services\LaundryOrderService;
use Illuminate\Http\Request;

class LaundryOrderController extends Controller
{
    public function __construct(private LaundryOrderService $orderService) {}

    public function index(Request $request)
    {
        if ($request->user()?->role === 'admin') {
            $orders = $this->orderService->getAll();
        } else {
            $orders = $this->orderService->getForUser($request->user()->id);
        }

        return response()->json($orders);
    }

    public function store(StoreLaundryOrderRequest $request)
    {
        $order = $this->orderService->create($request->validated());
        return response()->json($order, 201);
    }

    public function show($id)
    {
        $order = \App\Models\LaundryOrder::with(['customer', 'items.service', 'payment'])->findOrFail($id);
        return response()->json($order);
    }

    public function update(UpdateLaundryOrderRequest $request, $id)
    {
        $order = \App\Models\LaundryOrder::findOrFail($id);
        $order = $this->orderService->update($order, $request->validated());
        return response()->json($order);
    }

    public function destroy($id)
    {
        $order = \App\Models\LaundryOrder::findOrFail($id);
        $order->delete();
        return response()->json(null, 204);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'string', 'in:baru,diproses,siap_diambil,sedang_diantar,selesai,dibatalkan'],
        ]);

        $order = \App\Models\LaundryOrder::findOrFail($id);
        $order = $this->orderService->updateStatus($order, $request->input('status'));
        return response()->json($order);
    }
}