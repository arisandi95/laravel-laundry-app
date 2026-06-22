<?php

namespace App\Services;

use App\Models\LaundryOrder;
use App\Models\LaundryService;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaundryOrderService
{
    public function create(array $data): LaundryOrder
    {
        DB::beginTransaction();
        try {
            $orderNumber = 'ORD-'.strtoupper(uniqid());

            $order = LaundryOrder::create([
                'order_number' => $orderNumber,
                'user_id' => Auth::id(),
                'customer_id' => $data['customer_id'],
                'service_type' => $data['service_type'],
                'total_weight_or_qty' => $data['total_weight_or_qty'],
                'order_date' => $data['order_date'],
                'estimated_completion_date' => $data['estimated_completion_date'] ?? null,
                'pickup_type' => $data['pickup_type'],
                'notes' => $data['notes'] ?? null,
                'status' => 'baru',
                'pickup_address' => $data['pickup_address'] ?? null,
                'subtotal' => 0,
                'tax' => 0,
                'discount' => $data['discount'] ?? 0,
                'total_amount' => 0,
                'delivery_status' => null,
            ]);

            $subtotal = 0;
            foreach ($data['items'] as $itemData) {
                $service = LaundryService::findOrFail($itemData['laundry_service_id']);
                $lineTotal = $service->unit_price * $itemData['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'laundry_service_id' => $service->id,
                    'service_name' => $service->name,
                    'unit_price' => $service->unit_price,
                    'quantity' => $itemData['quantity'],
                    'line_total' => $lineTotal,
                    'unit_type' => $service->unit_type,
                    'notes' => $itemData['notes'] ?? null,
                ]);

                $subtotal += $lineTotal;
            }

            $tax = $subtotal * 0.1;
            $totalAmount = $subtotal + $tax - ($order->discount ?? 0);

            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total_amount' => $totalAmount,
            ]);

            DB::commit();
            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function update(LaundryOrder $order, array $data): LaundryOrder
    {
        DB::beginTransaction();
        try {
            $order->update([
                'customer_id' => $data['customer_id'] ?? null,
                'service_type' => $data['service_type'],
                'total_weight_or_qty' => $data['total_weight_or_qty'],
                'order_date' => $data['order_date'],
                'estimated_completion_date' => $data['estimated_completion_date'] ?? null,
                'pickup_type' => $data['pickup_type'],
                'pickup_address' => $data['pickup_address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'status' => $data['status'] ?? $order->status,
            ]);

            $order->items()->delete();
            $subtotal = 0;

            foreach ($data['items'] as $itemData) {
                $service = LaundryService::findOrFail($itemData['laundry_service_id']);
                $lineTotal = $service->unit_price * $itemData['quantity'];

                $order->items()->create([
                    'laundry_service_id' => $service->id,
                    'service_name' => $service->name,
                    'unit_price' => $service->unit_price,
                    'quantity' => $itemData['quantity'],
                    'line_total' => $lineTotal,
                    'unit_type' => $service->unit_type,
                    'notes' => $itemData['notes'] ?? null,
                ]);

                $subtotal += $lineTotal;
            }

            $tax = $subtotal * 0.1;
            $totalAmount = $subtotal + $tax - ($order->discount ?? 0);

            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total_amount' => $totalAmount,
            ]);

            if (($data['status'] ?? $order->status) === 'selesai') {
                $order->update(['delivery_status' => 'delivered']);
            }

            DB::commit();

            return $order->refresh();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateStatus(LaundryOrder $order, string $status): LaundryOrder
    {
        DB::beginTransaction();
        try {
            $order->update(['status' => $status]);

            if ($status === 'selesai') {
                $order->update(['delivery_status' => 'delivered']);
            }

            DB::commit();
            return $order;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function getForUser(int $userId)
    {
        return LaundryOrder::where('user_id', $userId)
            ->with(['customer', 'items.service', 'payment'])
            ->orderByDesc('order_date')
            ->get();
    }

    public function getAll()
    {
        return LaundryOrder::with(['customer', 'user', 'items', 'payment'])
            ->orderByDesc('order_date')
            ->get();
    }
}