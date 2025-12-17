<?php

namespace App\Http\Requests\Api\User\Booking;

use App\Enum\BookingStatus;
use App\Filters\BookingFilters;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetBookingHistoryRequest extends FormRequest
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
            'filter.type' => ['required', Rule::in(BookingFilters::CURRENT, BookingFilters::HISTORY)],
        ];
    }

}
