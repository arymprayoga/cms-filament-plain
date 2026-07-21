<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HeroSlideRequest extends FormRequest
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
            'description' => 'nullable|string',
            'link' => 'nullable|url|max:255',
            'button_text' => 'nullable|string|max:100',
            'sort_order' => 'required|integer',
            'is_active' => 'boolean',
        ];

        // Handle unique slug validation for Laravel 13 route model binding
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $heroSlideId = $this->route('hero_slide');
            if (is_object($heroSlideId)) {
                $heroSlideId = $heroSlideId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:hero_slides,slug,'.$heroSlideId;
        } else {
            $rules['slug'] = 'required|string|max:255|unique:hero_slides,slug';
        }

        return $rules;
    }
}
