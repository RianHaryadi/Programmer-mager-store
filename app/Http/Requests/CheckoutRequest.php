<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Merge JSON body into the request data so validation works
     * whether the request comes as form-data or application/json (AJAX).
     */
    protected function prepareForValidation(): void
    {
        if ($this->isJson()) {
            $json = $this->json()->all();
            $this->merge($json);
        }
    }

    public function rules(): array
    {
        return [
            'notes'          => 'nullable|string|max:500',
            'payment_method' => 'nullable|string|max:50',
        ];
    }
}

