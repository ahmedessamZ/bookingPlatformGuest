<?php

namespace App\Http\Requests\Api\Host\Experience;

use App\Filters\HostBookingFilters;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSecondStepRequest extends FormRequest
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
            'id' => ['required', 'string', 'exists:experiences,id,user_id,' . auth('api')->id()],

            'offer_food' => ['required', 'boolean'],
            'menu_ar' => ['nullable', 'string', 'max:65535'],
            'menu_en' => ['nullable', 'string', 'max:65535'],

            'is_stay_enabled' => ['required', 'boolean'],
            'stay.description_en' => ['required_if:is_stay_enabled,true', 'string', 'max:65535'],
            'stay.description_ar' => ['required_if:is_stay_enabled,true', 'string', 'max:65535'],
            'stay.permit_number' => ['required_if:is_stay_enabled,true', 'integer'],
            'stay.id_number' => ['required_if:is_stay_enabled,true', 'integer'],
            'stay.min_guest_number' => ['required_if:is_stay_enabled,true', 'integer', 'min:1'],
            'stay.max_guest_number' => ['required_if:is_stay_enabled,true', 'integer', 'min:1'],
            'stay.price_per_day_before' => ['required_if:is_stay_enabled,true', 'numeric', 'min:0'],
            'stay.has_special_price' => ['required_if:is_stay_enabled,true', 'boolean'],
            'stay.special_price_before' => ['required_if:stay.has_special_price,true', 'numeric', 'min:0'],
            'stay.special_days' => ['required_if:stay.has_special_price,true', 'array'],
            'stay.special_days.*' => ['integer', 'between:0,6'],
            'stay.check_in_out' => ['required_if:is_stay_enabled,true', 'array'],
            'stay.check_in_out.*.check_in' => ['required', 'date_format:H:i'],
            'stay.check_in_out.*.check_out' => ['required', 'date_format:H:i'],

            'is_experience_enabled' => ['required', 'boolean'],
            'experience.is_group_booking_enabled' => ['nullable', 'boolean'],
            'experience.description_en' => ['required_if:is_experience_enabled,true', 'string', 'max:65535'],
            'experience.description_ar' => ['required_if:is_experience_enabled,true', 'string', 'max:65535'],
            'experience.max_guest_number' => ['required_if:is_experience_enabled,true', 'integer', 'min:1'],
            'experience.min_guest_number' => ['required_if:is_experience_enabled,true', 'integer', 'min:1'],
            'experience.price_per_day_before' => ['required_if:is_experience_enabled,true', 'numeric', 'min:0'],
            'experience.has_special_price' => ['required_if:is_experience_enabled,true', 'boolean'],
            'experience.special_price_before' => ['required_if:experience.has_special_price,true', 'numeric', 'min:0'],
            'experience.special_days' => ['required_if:experience.has_special_price,true', 'array'],
            'experience.special_days.*' => ['integer', 'between:0,6'],
            'experience.check_in_out' => ['required_if:is_experience_enabled,true', 'array'],
            'experience.check_in_out.*.check_in' => ['required', 'date_format:H:i'],
            'experience.check_in_out.*.check_out' => ['required', 'date_format:H:i'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }

}
