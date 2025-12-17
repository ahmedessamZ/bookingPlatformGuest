<?php

namespace App\Http\Requests\Api\User\Auth;



use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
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
            'first_name' => ['required', 'string', 'max:225'],
            'last_name' => ['required', 'string', 'max:225'],
            'gender_id' => ['required', 'in:"1","2"'],
            'country_id' => ['required', 'exists:countries,id'],
            'image' => ['url']
        ];
    }
}
