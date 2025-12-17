<?php

namespace App\Http\Requests\Api\Host\Experience;

use App\Enum\Categories;
use App\Enum\DoorType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExperienceStepOneRequest extends FormRequest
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

        $experienceId = $this->route('id');
        return [
            'title_ar' => ['required', 'string', 'min:3', 'max:100', Rule::unique('experiences', 'title_ar')->ignore($experienceId)->whereNull('deleted_at')],
            'title_en' => ['required', 'string', 'min:3', 'max:100', Rule::unique('experiences', 'title_en')->ignore($experienceId)->whereNull('deleted_at')],
            'unit_type' => ['required','string', Rule::in(Categories::values())],
            'view_type' => ['required','array'],
            'view_type.*' => ['required', Rule::in(DoorType::values())],
            'category_ids' => ['required','array'],
            'category_ids.*' => [Rule::exists('categories', "id")],
        ];
    }
}
