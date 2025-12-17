<?php

namespace App\Rules;

use App\Repositories\UserRepository;
use Illuminate\Contracts\Validation\ValidationRule;

class SocialEmailUniqueRule implements ValidationRule
{
    private string $socialId;

    public function __construct(string $socialId)
    {
        $this->socialId = $socialId;
    }

    /**
     * Validate the attribute.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        if (app(UserRepository::class)->emailAlreadyExistsInSocialRegister($this->socialId, $value)) {
            $fail(__("validation.unique"));
        }
    }
}
