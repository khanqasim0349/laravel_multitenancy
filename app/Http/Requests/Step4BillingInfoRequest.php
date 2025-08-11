<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Step4BillingInfoRequest extends FormRequest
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
            'billing_name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'country' => ['required', 'string', 'size:2'],
            'phone' => ['required', 'string', 'regex:/^\+[1-9]\d{1,14}$/'],
        ];
    }
}
