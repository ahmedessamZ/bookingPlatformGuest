<?php

namespace App\Http\Requests\Api\Host\Experience;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateExperienceStepFiveRequest extends FormRequest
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
            'id' => ['required', 'string', 'exists:experiences,id,user_id,' . auth('api')->id()],

            'images' => [
                'required',
                'array',
                'min:4',
            ],
            'images.*.path' => [
                'required',
                'string',
                'max:255',
            ],
            'images.*.is_featured' => [
                'required',
                'boolean',
            ],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }
}
