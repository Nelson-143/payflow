<?php
// app/Http/Requests/Employee/StoreEmployeeRequest.php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $accountId = auth()->user()->account_id;

        return [
            // Basic Information
            'branch_id' => 'required|exists:branches,id',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'employee_code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('employees')->where('account_id', $accountId)
            ],

            // Personal Details
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'other_names' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'date_of_birth' => 'nullable|date|before:today',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',

            // Employment Details
            'hire_date' => 'required|date|before_or_equal:today',
            'employment_status' => 'required|in:active,on_leave,suspended',

            // Identification
            'national_id' => 'nullable|string|max:20',
            'tax_id' => 'nullable|string|max:20',
            'biometric_id' => 'nullable|string|max:50',

            // Photo
            'passport_photo' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:2048',

            // User Account Creation
            'create_user_account' => 'boolean',
            'username' => 'required_if:create_user_account,true|nullable|string|unique:users,username',
            'email' => 'required_if:create_user_account,true|nullable|email|unique:users,email',
            'password' => 'required_if:create_user_account,true|nullable|string|min:8',

            // Contacts (array)
            'contacts' => 'nullable|array',
            'contacts.*.type' => 'required_with:contacts|in:phone,email,emergency',
            'contacts.*.value' => 'required_with:contacts|string|max:255',
            'contacts.*.is_primary' => 'boolean',

            // Addresses (array)
            'addresses' => 'nullable|array',
            'addresses.*.type' => 'required_with:addresses|in:residential,postal,emergency',
            'addresses.*.address' => 'required_with:addresses|string',
            'addresses.*.city' => 'nullable|string|max:100',
            'addresses.*.region' => 'nullable|string|max:100',
            'addresses.*.country' => 'nullable|string|max:100',

            // Bank Details (array)
            'bank_details' => 'nullable|array',
            'bank_details.*.bank_name' => 'required_with:bank_details|string|max:255',
            'bank_details.*.bank_branch' => 'nullable|string|max:255',
            'bank_details.*.account_name' => 'required_with:bank_details|string|max:255',
            'bank_details.*.account_number' => 'required_with:bank_details|string|max:50',
            'bank_details.*.is_active' => 'boolean',
        ];
    }

    public function messages()
    {
        return [
            'branch_id.required' => 'Please select a branch.',
            'first_name.required' => 'First name is required.',
            'last_name.required' => 'Last name is required.',
            'hire_date.required' => 'Hire date is required.',
            'username.required_if' => 'Username is required when creating a user account.',
            'email.required_if' => 'Email is required when creating a user account.',
            'password.required_if' => 'Password is required when creating a user account.',
            'passport_photo.max' => 'Photo must not exceed 2MB.',
        ];
    }
}
