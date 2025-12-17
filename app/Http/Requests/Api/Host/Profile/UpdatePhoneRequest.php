<?php

namespace App\Http\Requests\Api\Host\Profile;


use Illuminate\Foundation\Http\FormRequest;

/**
 * @property mixed phone
 */
class UpdatePhoneRequest extends FormRequest
{    /**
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
            'phone' => ['required', 'regex:/^\d{1,3}-\d{9,13}$/'],
        ];
    }

}
