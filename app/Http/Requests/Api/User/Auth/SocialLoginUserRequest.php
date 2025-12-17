<?php

namespace App\Http\Requests\Api\User\Auth;


use App\Enum\SocialType;
use App\Repositories\UserRepository;
use App\Rules\SocialEmailUniqueRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property mixed email
 * @property mixed phone
 * @property mixed password
 */
class SocialLoginUserRequest extends FormRequest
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
            "social_id"   => ["required"],
            "social_type" => ["required", Rule::in([SocialType::FACEBOOK->value, SocialType::GOOGLE->value, SocialType::APPLE->value])],
            "email"       => [Rule::requiredIf(!app(UserRepository::class)->getSocialUser($this->get("social_id"), $this->get("social_type"))), "email", new SocialEmailUniqueRule($this->get("social_id"))],
        ];
    }
}
