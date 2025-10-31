<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class AdminOtpRequest extends FormRequest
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
            "otp_code" =>"required|digits:6"
        ];
    }

    public function messages(){
        return [
            "otp_code.required" => "You must enter the numbers that were sent to you.",
            "otp_code.digits" => "You must enter the numbers that were sent to you.", 
        ];
    }
}
