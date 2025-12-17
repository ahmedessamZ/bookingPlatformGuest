<?php

namespace App\Http\Resources\Website\Blog;

use App\Http\Resources\Common\MediaResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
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
            'slug' => $this->slug,
            'title' => getLocalizedKey($this, 'title'),
            'content' => getLocalizedKey($this, 'content'),
            'date' => $this->created_at->locale(app()->getLocale())->translatedFormat('M d, Y'),
            'image' => new MediaResource($this->getFirstMedia('image')),
            'wide_image' => new MediaResource($this->getFirstMedia('wide_image')),
            'author' => new AuthorResource($this->author),
            'url' => route('blog.show', ['slug' => $this->slug]),
        ];
    }
}
