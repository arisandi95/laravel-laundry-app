<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLaundryServiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'unit_type' => ['required', 'string', 'max:20', 'in:kilo,pcs,set'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'category' => ['required', 'string', 'max:50', 'in:cuci,setrika,komplit,express'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}