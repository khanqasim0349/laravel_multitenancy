<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Step2PasswordRequest extends FormRequest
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
            'password' => [
                'required', 'string', 'min:8',
                'regex:/[a-z]/',    // Lowercase
                'regex:/[A-Z]/',    // Uppercase
                'regex:/[0-9]/',    // Number
                'regex:/[@$!%*#?&]/', // Special char
                'confirmed'
            ],
        ];
    }
}
