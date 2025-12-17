<?php

namespace App\Http\Requests\Api\Host\Profile;



use App\Enum\HostLanguage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            "about_ar"  => ["nullable", "string"],  //please keep it optional for mobile
            "about_en"  => ["nullable", "string"],   //please keep it optional for mobile
            "city_id"   => ["nullable", "exists:cities,id"],  //please keep it optional for mobile
            "english_level" => ["nullable", Rule::in(HostLanguage::values())],  //please keep it optional for mobile
            "gender_id" => ["nullable", 'in:"1","2"'],  //please keep it optional for mobile
        ];
    }
}
