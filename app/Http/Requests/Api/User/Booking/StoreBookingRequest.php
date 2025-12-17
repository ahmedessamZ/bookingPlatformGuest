<?php

namespace App\Http\Requests\Api\User\Booking;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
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
            'experience_id' => 'required|string|exists:experiences,id',
            'type' => 'required|integer|in:1,2,3',
            'dates' => 'required|array|min:1',
            'dates.*' => 'required|date|after_or_equal:today',
            'guests' => 'required|array',
            'guests.males' => 'sometimes|integer|min:0',
            'guests.females' => 'sometimes|integer|min:0',
            'guests.children' => 'sometimes|integer|min:0',
            'extra_services' => 'sometimes|array',
            'extra_services.*.id' => 'required_with:extra_services|string|exists:experience_amenities,id',
            'extra_services.*.quantity' => 'required_with:extra_services|integer|min:1',
            'notes_for_host' => 'nullable|string|max:500',
            'promo_code' => 'nullable|string|max:50',
            'time' => 'nullable|date_format:H:i',
            'device_id' => "required"
        ];
    }

}
