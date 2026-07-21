<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
        ];

        // Handle unique slug validation for Laravel 13 route model binding
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $productId = $this->route('product');
            if (is_object($productId)) {
                $productId = $productId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:products,slug,'.$productId;
        } else {
            $rules['slug'] = 'required|string|max:255|unique:products,slug';
        }

        return $rules;
    }
}
