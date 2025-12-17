<?php

namespace App\Http\Requests\Api\User\Auth\V2;

use App\Enum\SocialType;
use App\Enum\UserType;
use App\Rules\PhoneUniqueRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompleteUserRequest extends FormRequest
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
            'first_name'    => ['required', 'max:255'],
            'last_name'     => ['required', 'max:255'],
            'user_type'     => ['required', Rule::in([UserType::USER->value, UserType::COMPANY->value])],
            'email' => ['required', 'email', Rule::unique("users", "email")->whereNull("deleted_at")->ignore(request()->user()->id)],
            'phone' => ['required', 'regex:/^\d{1,3}-\d{9,13}$/', Rule::unique("users", "phone")->whereNull("deleted_at")->ignore(request()->user()->id)],
            'gender_id' => ['required', 'in:"1","2"'],
            'country_id' => ['required', 'exists:countries,id'],
            'about_you' => ['nullable', 'string', "max:9999"],
            'image' => "nullable"
        ];
    }
}
