<?php

namespace App\Http\Requests\Api\User\Auth\V2;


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
            'phone' => ['required_without:email', 'regex:/^\d{1,3}-\d{9,13}$/'],
            'email' => ['required_without:phone', 'email'],
        ];
    }
}
