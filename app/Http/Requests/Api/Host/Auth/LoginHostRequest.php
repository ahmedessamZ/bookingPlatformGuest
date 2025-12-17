<?php

namespace App\Http\Requests\Api\Host\Auth;


use Illuminate\Foundation\Http\FormRequest;
use App\Enum\UserType;

class LoginHostRequest extends FormRequest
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
            'phone' => ['required_without:email', 'regex:/^\d{1,3}-\d{9,13}$/', function ($attribute, $value, $fail) {
                $this->validateHostAccount($attribute, $value, $fail);
            }],
            'email' => ['required_without:phone', 'email', function ($attribute, $value, $fail) {
                $this->validateHostAccount($attribute, $value, $fail);
            }],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Validate if the account is registered as a host
     */
    public function validateHostAccount($attribute, $value, $fail)
    {
        if ($value) {
            $query = \App\Models\User::where('type', UserType::HOST->value);
            
            if ($attribute === 'phone') {
                $phoneParts = explode('-', $value);
                $query->where('c_code', $phoneParts[0])->where('phone', $phoneParts[1]);
            } else {
                $query->where('email', $value);
            }
            
            if (!$query->exists()) {
                $fail(__('Your account is not registered as a host.'));
            }
        }
    }
}
