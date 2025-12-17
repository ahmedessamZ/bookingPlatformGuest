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

class HomeController extends BaseController
{
    protected string $viewPath = 'pages.home';

    protected string $pageName = 'Home';

    // constructor
    public function __construct(
        public GetExperiencesService $getExperiencesService,
        public GetCategoriesService $getCategoriesService,
        public GetFeaturedExperiencesService $getFeaturedExperiencesService,
        public GetTopRatedExperiencesService $getTopRatedExperiencesService,
        public GetMediaService $getMediaService,
        public GetTestimonialsService $getTestimonialsService
    ) {
        parent::__construct();
    }

    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index()
    {
        return $this->view($this->viewPath, [
            'selectedFilterCategories' => $this->getSelectedFilterCategoriesData(),
            'categories' => $this->getCategoriesData(),
            'popularExperiences' => $this->getPopularExperiencesData(),
            'topRatedExperiences' => $this->getTopRatedExperiencesData(),
            'media' => $this->getMediaData(),
            'testimonials' => $this->getTestimonialsData(),
        ]);
    }

    private function getSelectedFilterCategoriesData(): array
    {
        //todo to be refactored with service to retrieve the categories set from dashboard
        $categoryIds = [
            'dac3996c-447c-4c73-903b-c48b6c0c10a5',
            'f500e459-0007-4243-838d-33889a168610',
            '36f2f02a-d9b0-4194-a3d0-6335d9a18719',
            '768169da-fbad-4920-b3a2-64eb35e5d2b2',
            'fd28451f-afb4-4f40-8df3-b7b9a6462294',
        ];

        return Category::whereIn('id', $categoryIds)
            ->get()
            ->map(function ($category) {
                return str_replace('"', '', getLocalizedKey($category, 'title'));
            })
            ->toArray();
    }

    private function getCategoriesData()
    {
        $locale = app()->getLocale();
        return \Illuminate\Support\Facades\Cache::remember("home_categories_data_{$locale}", now()->addHours(500), function () {
            $dto = new GetCategoryDto(['paginated' => false]);

            $categories = $this->getCategoriesService->setDto($dto)->execute()->load(['experiences']);

            $categoriesCollection = new GetCategoryCollection($categories, false);

            $categoriesData = collectionToArray($categoriesCollection);

            return $categoriesData['data']['categories'] ?? [];
        });
    }

    private function getPopularExperiencesData()
    {
        $experiencesDto = new GetExperienceDto(['paginated' => false, 'limit' => 8]);

        $experiences = $this->getFeaturedExperiencesService->setDto($experiencesDto)->execute();

        $experiencesCollection = new GetExperienceCollection($experiences, false);

        $experiencesData = collectionToArray($experiencesCollection);

        return $experiencesData['data']['experiences'] ?? [];
    }

    private function getTopRatedExperiencesData()
    {
        $experiencesDto = new GetExperienceDto(['paginated' => false, 'limit' => 4]);

        $experiences = $this->getTopRatedExperiencesService->setDto($experiencesDto)->execute();

        $experiencesCollection = new GetExperienceCollection($experiences, false);

        $experiencesData = collectionToArray($experiencesCollection);

        return $experiencesData['data']['experiences'] ?? [];
    }

    private function getMediaData()
    {
        $mediaDto = new GetMediaDto(['activation' => true]);

        $media = $this->getMediaService->setDto($mediaDto)->execute();

        $mediaCollection = GetMediaResource::collection($media);

        $mediaData = collectionToArray($mediaCollection);

        return $mediaData['data'] ?? [];
    }

    private function getTestimonialsData()
    {
        $testimonialsDto = new GetTestimonialDto(['activation' => true]);

        $testimonials = $this->getTestimonialsService->setDto($testimonialsDto)->execute();

        $testimonialsCollection = GetTestimonialResource::collection($testimonials);

        $testimonialsData = collectionToArray($testimonialsCollection);

        return $testimonialsData['data'] ?? [];
    }

    public function AllPopularAxperiencesPage(Request $request): view
    {
        $request->merge(['popular_experiences' => true]);
        $data = $this->getExperiencesData($request);
        return view('pages.experiences.experiences', [
            'experiences' => $data['experiences'] ?? [],
            'pagination'  => $data['pagination'] ?? [],
            'paginationRoute' => 'popular-experiences',
            'pageTitle' =>  __('Popular Experiences'),
        ]);
    }

    public function AllTopRatedRxperiences(Request $request): view
    {
        $request->merge(['top_rated_experiences' => true]);
        $data = $this->getExperiencesData($request);
        return view('pages.experiences.experiences', [
            'experiences' => $data['experiences'] ?? [],
            'pagination'  => $data['pagination'] ?? [],
            'paginationRoute' => 'top-rated-experiences',
            'pageTitle' =>   __('Top Rated Experiences'),
        ]);
    }

    public function showCategory(Request $request, $id): view
    {
        $request->merge(['category_id' => $id]);
        $data = $this->getExperiencesData($request);
        return view('pages.experiences.experiences', [
            'experiences' => $data['experiences'] ?? [],
            'pagination'  => $data['pagination'] ?? [],
            'paginationRoute' => 'category',
            'pageTitle' => __('Category Experiences'),
            'category' => Category::findOrFail($id),
        ]);
    }

    private function getExperiencesData($request): array
    {
        $filters = new ExperienceFilters($request);
        $experiences = $this->getExperiencesService->setFilters($filters)->setDto(new GetExperienceDTO([]))->execute();
        $experiencesCollection = new GetExperienceCollection($experiences, true);
        $experiencesData = collectionToArray($experiencesCollection);

        return $experiencesData['data'] ?? [];
    }

    public function switchCurrency($code)
    {
        session(['currency' => $code]);
        return redirect()->back();
    }
}
