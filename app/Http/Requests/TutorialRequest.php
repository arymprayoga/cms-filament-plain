<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TutorialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:tutorials,slug',
            'description' => 'nullable|string',
            'video_url' => 'nullable|url|max:500',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $tutorialId = $this->route('tutorial');
            if (is_object($tutorialId)) {
                $tutorialId = $tutorialId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:tutorials,slug,'.$tutorialId;
        }

        return $rules;
    }
}
