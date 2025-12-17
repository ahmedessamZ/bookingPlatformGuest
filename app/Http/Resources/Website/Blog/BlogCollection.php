<?php

namespace App\Http\Resources\Website\Blog;

use App\Traits\HasPagination;
use Illuminate\Http\Resources\Json\ResourceCollection;

class BlogCollection extends ResourceCollection
{
    use HasPagination;

    private  $articles;

    private bool $paginated;

    /**
     * Create a new resource instance.
     *
     * @param $articles
     * @param bool $paginated
     */
    public function __construct($articles, bool $paginated)
    {
        $this->articles = $articles;
        $this->paginated = $paginated;
    }
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {

        $data = [
            'articles' => BlogResource::collection($this->articles),
        ];

        if ($this->paginated) {
            $data['pagination'] = $this->getPaginationData($this->articles);
        }
        return $data;
    }
}
