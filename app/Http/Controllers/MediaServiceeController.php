<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Filters\ExperienceFilters;
use Illuminate\Contracts\View\View;
use App\DTOs\User\Media\GetMediaDto;
use App\Services\Media\GetMediaService;
use App\DTOs\User\Experience\GetCategoryDto;
use App\DTOs\User\Experience\GetExperienceDto;
use App\DTOs\User\Testimonial\GetTestimonialDto;
use App\Services\Experience\GetCategoriesService;
use App\Services\Experience\GetExperiencesService;
use App\Services\Testimonial\GetTestimonialsService;
use App\Http\Resources\Website\Media\GetMediaResource;
use App\Services\Experience\GetFeaturedExperiencesService;
use App\Services\Experience\GetTopRatedExperiencesService;
use App\Http\Resources\Website\Experience\GetCategoryCollection;
use App\Http\Resources\Website\Experience\GetExperienceCollection;
use App\Http\Resources\Website\Testimonial\GetTestimonialResource;
use App\Models\Media;

class MediaServiceeController extends BaseController
{
    protected string $viewPath = 'pages.media';

    protected string $pageName = 'Media';

    // constructor
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index()
    {
        $mediaServices = Media::query()
            ->where('activation', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return $this->view($this->viewPath . '.index', [
            'mediaServices' => $mediaServices
        ]);
    }
}
