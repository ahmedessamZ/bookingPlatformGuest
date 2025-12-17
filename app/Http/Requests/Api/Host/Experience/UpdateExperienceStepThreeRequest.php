<?php

namespace App\Http\Requests\Api\Host\Experience;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExperienceStepThreeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true; // Or implement your authentication logic
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id' => ['required', 'string', 'exists:experiences,id,user_id,' . auth('api')->id()],

            'special_request_en' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'special_request_ar' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'all_months' => [
                'required',
                'boolean',
            ],
            'has_special_months' => [
                'required',
                'boolean',
            ],
            'months' => [
                Rule::requiredIf(fn() => $this->input('has_special_months') === true),
                'array'
            ],
            'months.*' => [
                'string',
                Rule::in(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']),
            ],
            'all_days' => [
                'required',
                'boolean',
            ],
            'has_special_days' => [
                'required',
                'boolean',
            ],
            'days' => [
                Rule::requiredIf(fn() => $this->input('has_special_days') === true),
                'array',
            ],
            'days.*' => [
                'integer',
                Rule::in([0, 1, 2, 3, 4, 5, 6]),
            ],
            'services' => [
                'nullable',
                'array'
            ],
            'services.*.name_en' => [
                'required',
                'string',
                'max:255',
            ],
            'services.*.name_ar' => [
                'required',
                'string',
                'max:255',
            ],
            'services.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'services.*.price' => [
                'required',
                'numeric',
                'min:0.01',
                'regex:/^\d+(\.\d{1,2})?$/', // Ensure only up to 2 decimal places
            ],
            "specific_dates" => [
                'nullable',
                'array',
                function ($attribute, $value, $fail) {
                    $hasSpecificDates = !empty($value);
                    $hasAllDays = $this->input('all_days') === true;
                    $hasSpecialDays = $this->input('has_special_days') === true && !empty($this->input('days'));
                    $hasAllMonths = $this->input('all_months') === true;
                    $hasSpecialMonths = $this->input('has_special_months') === true && !empty($this->input('months'));

                    if ($hasSpecificDates) {
                        return;
                    }

                    $validCombination = 
                        ($hasAllDays && $hasAllMonths) ||
                        ($hasSpecialDays && $hasSpecialMonths) ||
                        ($hasAllDays && $hasSpecialMonths) ||
                        ($hasSpecialDays && $hasAllMonths);

                    if (!$validCombination) {
                        $fail('You must either provide specific dates or a valid combination of days and months.');
                    }
                }
            ],
            "specific_dates.*" => [
                'required',
            ],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }
}
