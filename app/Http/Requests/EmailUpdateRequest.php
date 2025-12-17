<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmailUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'updateEmail' => ['required', 'email', 'unique:users,email'],
            // 'g-recaptcha-response' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'updateEmail.required' => $this->getLocaleMessage('Email is required', 'البريد الإلكتروني مطلوب'),
            'updateEmail.email'    => $this->getLocaleMessage('Please provide a valid email', 'يرجى تقديم بريد إلكتروني صالح'),
            'updateEmail.unique'   => $this->getLocaleMessage('This email is already in use', 'هذا البريد الإلكتروني مستخدم سابقاً'),
        ];
    }

    private function getLocaleMessage(string $en, string $ar): string
    {
        return app()->getLocale() === 'ar' ? $ar : $en;
    }
}
