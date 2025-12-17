<?php

namespace App\Rules;

use App\Repositories\UserRepository;
use Illuminate\Contracts\Validation\ValidationRule;
use Closure;

class PhoneUniqueRule implements ValidationRule
{
    /**
     * Validate the attribute.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (app(UserRepository::class)->getUserByPhone($value)) {
            $fail(__("validation.unique"));
        }
    }
}
