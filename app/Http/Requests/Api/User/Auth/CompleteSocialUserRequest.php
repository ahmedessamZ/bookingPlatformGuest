<?php

namespace App\Http\Requests\Api\User\Auth;

use App\Enum\SocialType;
use App\Rules\PhoneUniqueRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompleteSocialUserRequest extends FormRequest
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
            "social_id"     => ["required", Rule::exists("users", "social_id")->where("social_type", $this->get("social_type"))],
            "social_type"   => ["required", Rule::in(SocialType::FACEBOOK->value, SocialType::GOOGLE->value, SocialType::APPLE->value)],
            'first_name'    => ['required', 'max:255'],
            'last_name'     => ['required', 'max:255'],
            'phone'         => ['required', 'regex:/^\d{1,3}-\d{9,13}$/', new PhoneUniqueRule],
            'country_id'    => ['required', 'exists:countries,id'],
            'gender_id'     => ['required', 'in:"1","2"'],
            'user_type'     => ['required'],
            "about_you"     => ["nullable"]
        ];
    }
}
