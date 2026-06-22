<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\LaundryOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(Request $request, $orderId)
    {
        $request->validate([
            'method' => ['required', 'string', 'in:tunai,transfer_bank,qris'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'status' => ['nullable', 'string', 'in:pending,paid,failed,refunded'],
            'transaction_reference' => ['nullable', 'string'],
        ]);

        $order = LaundryOrder::findOrFail($orderId);

        DB::beginTransaction();
        try {
            $payment = Payment::create([
                'order_id' => $order->id,
                'method' => $request->input('method'),
                'amount' => $request->input('amount'),
                'status' => $request->input('status', 'pending'),
                'transaction_reference' => $request->input('transaction_reference'),
                'paid_at' => $request->input('status') === 'paid' ? now() : null,
            ]);

            if ($payment->status === 'paid') {
                $order->update(['status' => 'selesai']);
            }

            DB::commit();
            return response()->json($payment, 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($orderId)
    {
        $payment = Payment::where('order_id', $orderId)->firstOrFail();
        return response()->json($payment);
    }
}