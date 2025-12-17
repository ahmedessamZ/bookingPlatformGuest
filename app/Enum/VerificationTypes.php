<?php

namespace App\Enum;

enum VerificationTypes: int
{
    case USER_REGISTER = 1;
    case RESET_PASSWORD = 2;
    case UPDATE_EMAIL = 3;
    case UPDATE_PASSWORD = 4;
    case UPDATE_PHONE = 5;
}
