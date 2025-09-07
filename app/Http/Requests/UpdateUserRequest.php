<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            //'username' => ['required','min:3', 'max:10',  Rule::unique('users', 'name')->ignore($this->route('user'))],
            'username' => 'required|min:3|max:10',
            'email' => ['required','email', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'phone'    => 'nullable|min:8|max:100',
            'password' => 'nullable|min:8|max:30|confirmed',
            /*'email_verified_at' => 'nullable',
            'created_at' => 'nullable',
            'updated_at' => 'nullable',*/
            'is_admin' => 'nullable',
        ];
    }

    public function messages(): array
    {
        return [
            'username.required' => "A username is required",
            'username.min' => "Username must be at least 3 characters",
            'username.max' => "Username must not exceed 10 characters",
            
            'email.required' => "An email address is required",
            'email.email' => "The email address must be valid",
            'email.unique' => "This email is already in use",
            
            'phone.min' => "Phone number must be at least 8 characters",
            'phone.max' => "Phone number must not exceed 100 characters",
            
            'password.min' => "Password must be at least 8 characters",
            'password.max' => "Password must not exceed 30 characters",
            'password.confirmed' => "Password confirmation does not match",
            
            'is_admin.boolean' => "Invalid value for admin field",
        
        ];
    }
}