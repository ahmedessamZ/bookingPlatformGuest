<?php

namespace App\Http\Requests\Website\Reviews;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:255'],
            'review' => ['required', 'max:1000'],
            'images' => ['nullable', 'array', 'max:10'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg', 'max:10024'],
        ];
    }

    public function messages(): array
    {
        return [
            'review.required' => __('Please write your review'),
            'review.max' => __('Review cannot be longer than 1000 characters'),
            'images.array' => __('Images must be in correct format'),
            'images.max' => __('You can upload up to 5 images'),
            'images.*.image' => __('File must be an image'),
            'images.*.mimes' => __('Only JPEG, PNG and JPG images are allowed'),
            'images.*.max' => __('Each image must be less than 10MB')
        ];
    }

}
