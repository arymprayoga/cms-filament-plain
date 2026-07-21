<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BusinessApplicationRequest extends FormRequest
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
            'company_name' => ['required', 'string', 'max:255'],
            'business_type' => ['required', 'string', 'max:255'],
            'contact_person' => ['required', 'string', 'max:255'],
            'business_email' => ['required', 'email', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'sales_channel' => ['required', 'string', 'max:255'],
            'company_website' => ['nullable', 'string', 'max:255'],
            'brands_carried' => ['required', 'string', 'max:1000'],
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
            'company_name.required' => 'The company name field is required.',
            'company_name.max' => 'The company name may not be greater than 255 characters.',
            'business_type.required' => 'The business type field is required.',
            'business_type.max' => 'The business type may not be greater than 255 characters.',
            'contact_person.required' => 'The contact person field is required.',
            'contact_person.max' => 'The contact person may not be greater than 255 characters.',
            'business_email.required' => 'The business email field is required.',
            'business_email.email' => 'Please enter a valid email address.',
            'business_email.max' => 'The business email may not be greater than 255 characters.',
            'country.required' => 'The country field is required.',
            'country.max' => 'The country may not be greater than 255 characters.',
            'sales_channel.required' => 'The sales channel field is required.',
            'sales_channel.max' => 'The sales channel may not be greater than 255 characters.',
            'company_website.max' => 'The company website may not be greater than 255 characters.',
            'brands_carried.required' => 'The brands carried field is required.',
            'brands_carried.max' => 'The brands carried may not be greater than 1000 characters.',
        ];
    }
}
