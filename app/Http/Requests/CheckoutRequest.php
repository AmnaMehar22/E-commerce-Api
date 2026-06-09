<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'shipping_name' => 'required|string|max:255',

            'shipping_phone' => 'required|string|max:20',

            'shipping_address' => 'required|string',

            'city' => 'required|string|max:255',

            'postal_code' => 'nullable|string|max:20',

            'coupon_code' => 'nullable|string'
        ];
    }
}
