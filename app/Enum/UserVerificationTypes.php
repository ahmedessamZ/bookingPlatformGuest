<?php

namespace App\Enum;

enum UserVerificationTypes: string
{
    case PHONE = 'phone';
    case EMAIL = 'email';
}
