<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'recipient_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:2000',
            'shipping_service_id' => 'required|integer|exists:shipping_services,id',
        ];
    }
}