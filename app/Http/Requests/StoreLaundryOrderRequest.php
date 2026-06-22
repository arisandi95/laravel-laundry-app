<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaundryOrderRequest extends FormRequest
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
            'order_date' => ['required', 'date', 'before_or_equal:today'],
            'estimated_completion_date' => ['nullable', 'date', 'after_or_equal:order_date'],
            'pickup_type' => ['required', 'string', 'in:ambil_di_toko,antar,jemput'],
            'notes' => ['nullable', 'string'],
            'pickup_address' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.laundry_service_id' => ['required', 'integer', 'exists:laundry_services,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.01'],
            'items.*.notes' => ['nullable', 'string'],
        ];
    }
}