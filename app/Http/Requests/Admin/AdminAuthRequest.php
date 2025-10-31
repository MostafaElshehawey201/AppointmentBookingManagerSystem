<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdminAuthRequest extends FormRequest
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
            "login" => "required",
            "password"=>"required|min:6|max:50",
        ];
    }

    public function messages(){
        return [
            "email.required_without" => "can enter email without phone",
            "email.email" => "email must be syntax email",
            "phone.required_without"=> "can enter phone without email",
            "phone.digits" => "The number must be numbers only and consist of 11 digits.",
            "password.required" => "Password must be entered",
            "password.min" => "The password cannot be less than 6 numbers.",
            "password.max" => "You have exceeded the maximum limit.",
        ];
    }
}
