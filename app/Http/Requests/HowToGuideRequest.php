<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HowToGuideRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:how_to_guides,slug',
            'content' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'featured' => 'boolean',
            'user_id' => 'required|exists:users,id',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $howToGuideId = $this->route('how_to_guide');
            if (is_object($howToGuideId)) {
                $howToGuideId = $howToGuideId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:how_to_guides,slug,'.$howToGuideId;
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The title field is required.',
            'subtitle.string' => 'The subtitle must be a string.',
            'subtitle.max' => 'The subtitle may not be greater than 255 characters.',
            'slug.required' => 'The slug field is required.',
            'slug.unique' => 'The slug must be unique.',
            'status.required' => 'The status field is required.',
            'status.in' => 'The status must be either draft or published.',
            'featured.boolean' => 'The featured field must be true or false.',
            'user_id.required' => 'The author field is required.',
            'user_id.exists' => 'The selected author is invalid.',
        ];
    }
}
