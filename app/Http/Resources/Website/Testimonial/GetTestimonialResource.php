<?php

namespace App\Http\Resources\Website\Testimonial;

use Illuminate\Http\Request;
use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class GetTestimonialResource extends JsonResource
{
     /**
     * Transform the resource into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => getLocalizedKey($this, 'name'),
            'role' => $this->role,
            'rating' => $this->rating,
            'date' => $this->created_at->format('Y-m-d'),
            'testimonial' => [getLocalizedKey($this, 'description')],
            'experience_id' => $this->experience_id,
            'image' => new MediaResource($this->getFirstMedia('testimonials')),
        ];
    }
}
