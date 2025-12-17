<?php

namespace App\Http\Requests\Api\Host\Experience;

use App\Enum\Categories;
use App\Enum\DoorType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreExperienceStepOneRequest extends FormRequest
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
            'title_ar' => ['required','string', Rule::unique('experiences', 'title_ar')->whereNull('deleted_at')],
            'title_en' => ['required','string', Rule::unique('experiences', 'title_en')->whereNull('deleted_at')],
            'unit_type' => ['required','string', Rule::in(Categories::values())],
            'view_type' => ['required','array','distinct'],
            'view_type.*' => ['required', Rule::in(DoorType::values())],
            'category_ids' => ['required','array'],
            'category_ids.*' => [Rule::exists('categories', "id")],
        ];
    }
}
