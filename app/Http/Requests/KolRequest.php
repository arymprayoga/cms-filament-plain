<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class KolRequest extends FormRequest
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
            'judul' => 'required|string|max:255',
            'video' => 'nullable|url|max:500',
            'caption' => 'nullable|string|max:1000',
            'featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];

        // Handle unique slug validation for Laravel 13 route model binding
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $kolId = $this->route('kol');
            if (is_object($kolId)) {
                $kolId = $kolId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:kols,slug,'.$kolId;
        } else {
            $rules['slug'] = 'required|string|max:255|unique:kols,slug';
        }

        return $rules;
    }
}
