<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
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
            'subtitle' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:articles,slug',
            'content' => 'nullable|string',
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'featured' => 'boolean',
            'user_id' => 'required|exists:users,id',
        ];

        // For updates, ignore the current record's slug
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $articleId = $this->route('article');
            if (is_object($articleId)) {
                $articleId = $articleId->id;
            }
            $rules['slug'] = 'required|string|max:255|unique:articles,slug,'.$articleId;
        }

        return $rules;
    }

    /**
     * Get custom messages for validator errors.
     */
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
