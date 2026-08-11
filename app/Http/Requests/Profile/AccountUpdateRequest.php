<?php
// app/Http/Requests/Profile/AccountUpdateRequest.php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class AccountUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $accountId = $this->user()->account_id;

        return [
            'name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|max:100',
            'tax_id' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255|unique:accounts,email,' . $accountId,
            'logo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048', // no SVG/HTML uploads
            'region' => 'required|in:mainland,zanzibar',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Company name is required.',
            'email.unique' => 'This email is already used by another account.',
            'logo.max' => 'Logo must not exceed 2MB.',
            'region.required' => 'Please select your region.',
        ];
    }
}
