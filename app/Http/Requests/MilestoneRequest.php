<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MilestoneRequest extends FormRequest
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
            'year' => 'required|integer|between:1900,2100',
            'featured' => 'boolean',
        ];

        // Handle unique slug validation for Laravel 13 route model binding
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $milestoneId = $this->route('milestone');
            if (is_object($milestoneId)) {
                $milestoneId = $milestoneId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:milestones,slug,'.$milestoneId;
        } else {
            $rules['slug'] = 'required|string|max:255|unique:milestones,slug';
        }

        return $rules;
    }
}
