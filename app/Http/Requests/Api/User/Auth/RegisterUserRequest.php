<?php

namespace App\Http\Requests\Api\User\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'first_name' => ['required', 'max:255'],
            'last_name' => ['required', 'max:255'],
            'password' => ['required', 'min:8', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/', 'regex:/[@$!%*?&]/'],
            'phone' => ['required', 'regex:/^\d{1,3}-\d{9,13}$/'],
            'email' => ['required', 'email', Rule::unique("users", "email")->whereNull("deleted_at")],
            'country_id' => ['required', 'exists:countries,id'],
            'gender_id' => ['required', 'in:"1","2"'],
            'user_type' => ['required']
        ];
    }
}
