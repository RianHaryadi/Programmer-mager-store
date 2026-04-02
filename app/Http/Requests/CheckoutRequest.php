<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'notes'          => 'nullable|string|max:500',
            'payment_method' => 'nullable|string|max:10',
        ];
    }
}
