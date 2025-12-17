<?php

namespace App\Http\Requests\Api\User\Booking;

use App\Enum\ExperienceType;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetAvailableDatesRequest extends FormRequest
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
            'start_date'=>['nullable', 'date', 'date_format:Y-m-d'],
            'end_date'=>['nullable','after_or_equal:start_date', 'date', 'date_format:Y-m-d'],
            'experience_id' => ['required', 'string', Rule::exists('experiences', 'id')],
            'available_days' => ['required', 'boolean'],
            'type' => ['nullable', 'integer', Rule::in([ExperienceType::EXPERIENCE->value, ExperienceType::STAY->value, ExperienceType::EXPERIENCE_AND_STAY->value])],
        ];
    }

}
