<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'included_files' => 'nullable|string', // Will be exploded by line break
            'cover_image' => 'image|max:2048', // 2MB max
            'preview_image' => 'nullable|image|max:5120', // 5MB max
        ];

        if ($this->isMethod('post')) {
            $rules['cover_image'] .= '|required';
            $rules['product_files'] = 'required|array|min:1';
            $rules['product_files.*'] = 'file|max:51200'; // max 50MB per file
        }
        else {
            $rules['cover_image'] .= '|nullable';
            $rules['product_files'] = 'nullable|array';
            $rules['product_files.*'] = 'file|max:51200';
        }

        return $rules;
    }
}
