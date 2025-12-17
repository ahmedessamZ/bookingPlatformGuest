<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PhoneUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'phone_number' => ['required', 'numeric', 'digits_between:7,15', Rule::unique('users', 'phone')->where('c_code', $this->input('country_code_number'))],
            'country_code_number' => ['required', 'numeric', 'max_digits:5'],
            // 'g-recaptcha-response' => ['required', 'string'],
        ];
    }
}
