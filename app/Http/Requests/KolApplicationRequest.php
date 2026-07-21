<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class KolApplicationRequest extends FormRequest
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
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'primary_platform' => ['required', 'string', 'in:TikTok,Instagram,YouTube,Facebook,Twitter,LinkedIn,Other'],
            'profile_links' => ['required', 'string', 'max:1000'],
            'content_description' => ['required', 'string', 'max:1000'],
            'audience_size' => ['required', 'string', 'max:255'],
            'why_interested' => ['required', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'The full name field is required.',
            'full_name.max' => 'The full name may not be greater than 255 characters.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'The email may not be greater than 255 characters.',
            'phone_number.max' => 'The phone number may not be greater than 255 characters.',
            'country.required' => 'The country field is required.',
            'country.max' => 'The country may not be greater than 255 characters.',
            'primary_platform.required' => 'The primary platform field is required.',
            'primary_platform.in' => 'The selected platform is invalid.',
            'profile_links.required' => 'The profile links field is required.',
            'profile_links.max' => 'The profile links may not be greater than 1000 characters.',
            'content_description.required' => 'The content description field is required.',
            'content_description.max' => 'The content description may not be greater than 1000 characters.',
            'audience_size.required' => 'The audience size field is required.',
            'audience_size.max' => 'The audience size may not be greater than 255 characters.',
            'why_interested.required' => 'The why interested field is required.',
            'why_interested.max' => 'The why interested may not be greater than 1000 characters.',
        ];
    }
}
