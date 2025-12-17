<?php

namespace App\Http\Requests\Api\User\Booking;

use App\Enum\ExperienceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ApplyPromoCodeRequest extends FormRequest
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
            'experience_id' => ['required', Rule::exists('experiences', 'id')],
            'type' => ['required', Rule::in(ExperienceType::STAY->value, ExperienceType::EXPERIENCE->value)],
            'dates' => ['required', 'array'],
            'time' => ['nullable', 'string'],
            'guests.males' => ['required', 'numeric'],
            'guests.females' => ['required', 'numeric'],
            'guests.children' => ['required', 'numeric'],
            'extra_services' => ['sometimes', 'array'],
            'notes_for_host' => ['nullable', 'string'],
            'promo_code' => ['required', 'string', Rule::exists('promocodes', 'code')],
        ];
    }

}
