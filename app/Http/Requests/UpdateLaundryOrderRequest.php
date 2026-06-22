<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLaundryOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'service_type' => ['required', 'string', 'max:50', 'in:cuci,setrika,komplit,express'],
            'total_weight_or_qty' => ['required', 'numeric', 'min:0.01'],
            'order_date' => ['required', 'date'],
            'estimated_completion_date' => ['nullable', 'date', 'after_or_equal:order_date'],
            'pickup_type' => ['required', 'string', 'in:ambil_di_toko,antar,jemput'],
            'notes' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:baru,diproses,siap_diambil,sedang_diantar,selesai,dibatalkan'],
            'pickup_address' => ['nullable', 'string'],
            'subtotal' => ['nullable', 'numeric', 'min:0'],
            'tax' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'total_amount' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.laundry_service_id' => ['required', 'integer', 'exists:laundry_services,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.notes' => ['nullable', 'string'],
        ];
    }
}