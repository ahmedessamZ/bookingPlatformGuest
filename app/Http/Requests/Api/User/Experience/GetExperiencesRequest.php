<?php

namespace App\Http\Requests\Api\User\Experience;

use App\Enum\ExperienceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetExperiencesRequest extends FormRequest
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
            'filters.number_people'=>'nullable|in:solo,couple,small_group,medium_group,large_group',
            'filters.time' => 'nullable|in:evening,afternoon,morning',
            'filters.city_id' => 'nullable|exists:cities,id',
            'filters.category_id' => 'nullable|exists:categories,id',
            'filters.type' => 'nullable|in:1,2,3',
            'filters.top_rated' => 'nullable|in:1,0',
            'filters.min' => 'nullable|numeric',
            'filters.max' => 'nullable|numeric',
            'filters.is_favorite' => 'nullable|in:1,0|numeric',
            'filters.featured' => 'nullable|in:1,0|numeric',
            'filters.check_in' => 'nullable|date',
            'filters.check_out' => 'nullable|date',
            'sort.near_by' => 'nullable|in:1,0',
            'sort.newest' => 'nullable|in:1,0',
            'sort.price' => 'nullable|in:desc,asc',
            'sort.high_rates' => 'nullable|in:1,0',
            'lat'          => 'required_if:sort.near_by,1|numeric',
            'lng'         => 'required_if:sort.near_by,1|numeric',
            'type' => ['nullable', 'integer', Rule::in([ExperienceType::EXPERIENCE->value, ExperienceType::STAY->value, ExperienceType::EXPERIENCE_AND_STAY->value])],
        ];
    }

}
