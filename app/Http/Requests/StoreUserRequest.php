<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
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
            'username' =>'required|min:3|max:10',
            'email' =>'required|unique:users|email',
            'phone' =>'min:8|max:100',
            'password' =>'required|min:8|max:30|confirmed',
        ];
    }

    public function messages(){

        return [
            'username.required'=>"An username address is required",
            'username.min'=>"Insufficient username",
            'username.max'=>"Username exaggerate",
            'email.required'=>"An email address is required", 
            'email.email'=>"The email address must be valid", 
            'password.required'=>"Password must be provided",
            'password.min'=>"Insufficient password",
            'password.max'=>"Password exaggerate",
            'password.confirmed'=>"Re-type your password as 
password_confirmation, passwords does not match"
        ];
    }
}
