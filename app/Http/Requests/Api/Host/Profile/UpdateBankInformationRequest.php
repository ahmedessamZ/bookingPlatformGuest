<?php

namespace App\Http\Requests\Api\Host\Profile;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @property mixed email
 * @property mixed phone
 * @property mixed password
 */
class UpdateBankInformationRequest extends FormRequest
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
            'holder_name' => ['required', 'string', 'min:3', 'max:255'],
            'bank_name' => ['required', 'string', 'min:3', 'max:255'],
            'iban' => ['required', 'string', 'regex:/^[A-Z0-9]+$/', 'min:15', 'max:34', Rule::unique("bank_information")->ignore(auth("api")->id(), "user_id")],
            'account_number' => ['required', 'digits_between:8,16', 'regex:/^[0-9]+$/']
        ];
    }
}
