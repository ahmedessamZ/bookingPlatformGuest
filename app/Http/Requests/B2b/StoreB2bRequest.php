<?php

namespace App\Http\Requests\B2b;

use App\Enum\B2bEnum;
use Illuminate\Foundation\Http\FormRequest;

class StoreB2bRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'requestType' => ['required', 'string', 'in:'.implode(',', B2bEnum::getLabels())],
            'requestSlug' => ['required', 'string'],
            'fullName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'number' => ['required', 'string', 'max:20'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'requirements' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'requestType.required' => __('Request type is required'),
            'requestType.in' => __('Invalid request type'),
            'requestSlug.required' => __('Request slug is required'),
            'fullName.required' => __('Full name is required'),
            'fullName.max' => __('Full name cannot exceed 255 characters'),
            'email.required' => __('Email is required'),
            'email.email' => __('Please enter a valid email address'),
            'number.required' => __('Phone number is required'),
            'date.required' => __('Date is required'),
            'date.after_or_equal' => __('Date must be today or later'),
            'requirements.max' => __('Requirements cannot exceed 1000 characters'),
        ];
    }
}
