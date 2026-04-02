<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequestForm extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'service_id' => 'nullable|exists:services,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'nullable|numeric|min:0',
            'deadline' => 'nullable|date|after:today',
            'reference_file' => 'nullable|file|max:10240', // max 10MB
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul request harus diisi.',
            'description.required' => 'Penjelasan kebutuhan aplikasi harus diisi rinci.',
            'deadline.after' => 'Target pengerjaan harus di masa depan.',
            'reference_file.max' => 'File referensi maksimal 10MB.',
        ];
    }
}
