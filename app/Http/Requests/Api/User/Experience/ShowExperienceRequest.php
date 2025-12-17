<?php

namespace App\Http\Requests\Api\User\Experience;

use App\Enum\ExperienceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ShowExperienceRequest extends FormRequest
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
            'type' => ['nullable', 'integer', Rule::in([ExperienceType::EXPERIENCE->value, ExperienceType::STAY->value, ExperienceType::EXPERIENCE_AND_STAY->value])],
        ];
    }

}
