<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'min:6', 'max:30'],
            'email' => ['required', 'email', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            'source' => ['required', Rule::in(['contact', 'consultation'])],
            'service_slug' => ['nullable', 'string', Rule::exists('services', 'slug')->where('status', 'published')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Enter your name.',
            'name.min' => 'Enter your name.',
            'phone.required' => 'Enter a phone number.',
            'phone.min' => 'Enter a phone number.',
            'email.required' => 'Enter a valid email address.',
            'email.email' => 'Enter a valid email address.',
            'message.required' => 'Write a short message, at least a sentence.',
            'message.min' => 'Write a short message, at least a sentence.',
        ];
    }
}
