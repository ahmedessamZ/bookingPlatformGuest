<?php

namespace App\Http\Requests\Api\User\Auth;


use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed email
 * @property mixed phone
 * @property mixed password
 */
class LoginUserRequest extends FormRequest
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
            'phone' => ['required', 'regex:/^\d{1,3}-\d{9,13}$/'],
            'password' => ['required', 'string', 'min:8', 'max:255', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/']
        ];
    }
}
