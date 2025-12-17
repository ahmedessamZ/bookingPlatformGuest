<?php

namespace App\Http\Requests\Api\Host\Experience;

use App\Enum\ActivationType;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStepFourRequest extends FormRequest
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
            'city_id' => ['required', 'string', 'exists:cities,id,activation,' . ActivationType::ACTIVE->value],
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'address' => ['required', 'string', 'max:255'],
        ];
    }

    public function prepareForValidation(): void
    {
        $this->merge([
            'id' => $this->route('id'),
        ]);
    }

}
