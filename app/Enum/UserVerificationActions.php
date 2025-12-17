<?php

namespace App\Enum;

enum UserVerificationActions: string
{
    case REGISTER = 'register';
    case RESET_PASSWORD = 'reset_password';
    case RESEND_OTP = 'resend_otp';
    case SEND_OTP = 'send_otp';
    case UPDATE_PHONE = 'update_phone';
    case UPDATE_EMAIL = 'update_email';
    case UPDATE_PASSWORD = 'update_password';
}
