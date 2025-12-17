<?php

namespace App\Http\Requests\Api\User\Booking;

use App\Enum\ExperienceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubmitFeedbackRequest extends FormRequest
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
            'answers' => ['required', 'array'],
            'answers.*.id' => ['required', Rule::exists('feedback_questions', 'id')],
            'answers.*.answer' => ['required'],
        ];
    }

}
