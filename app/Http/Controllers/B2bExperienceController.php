<?php

namespace App\Http\Controllers;

use App\Services\Response\WebSuccessResponse;
use Illuminate\Http\Request;
use App\Services\B2b\B2bService;
use App\Http\Resources\Website\B2b\B2bCollection;
use App\Http\Resources\Website\B2b\B2bResource;
use App\Enum\B2bEnum;
use App\Models\Partner;
use App\Http\Requests\B2b\StoreB2bRequest;
use Illuminate\Support\Facades\Log;

class B2bExperienceController extends BaseController
{
    protected string $viewPath = 'pages.b2b';

    public function __construct(
        public B2bService $b2bService,
    ) {
    }

    public function index(){

        $venues = $this->b2bService->getByType(B2bEnum::VENUES->value);
        $experiences = $this->b2bService->getByType(B2bEnum::EXPERIENCE->value);
        $customized = $this->b2bService->getByType(B2bEnum::CUSTOMIZED->value);
        
        $venues = $venues ? new B2bCollection($venues, false) : null;
        $experiences = $experiences ? new B2bCollection($experiences, false) : null;
        $customized = $customized ? new B2bCollection($customized, false) : null;
        
        $venues = collectionToArray($venues);
        $experiences = collectionToArray($experiences);
        $customized = collectionToArray($customized);
        
        $partners = Partner::active()->get();

        return $this->view("{$this->viewPath}.index", [
            'venues' => $venues['data'] ?? [],
            'experiences' => $experiences['data'] ?? [],
            'trips' => $customized['data'] ?? [],
            'partners'  => $partners,
        ]);
    }


    public function show($slug)
    {
        $experience = $this->b2bService->getBySlug($slug);

        $experience = $experience ? new B2bResource($experience) : null;

        $experience = collectionToArray($experience);

        return $this->view("{$this->viewPath}.show", [
            'experience' => $experience['data']
        ]);
    }

    public function store(StoreB2bRequest $request)
    {
        try {
            $this->b2bService->store($request->validated());            
            return (new WebSuccessResponse(
            message: __('Request added successfully, and will be available after Booking Review'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
        } catch (\InvalidArgumentException $e) {
            Log::error('B2B store failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()->withErrors([
                'error' => $e->getMessage()
            ])->withInput();
        }
    }

    public function list($type)
    {
        $types = [
            'venues' => [
                'enum' => B2bEnum::VENUES->value,
                'title' => __('Venues'),
                'description' => __('Discover how innovation and creativity drive meaningful change')
            ],
            'experiences' => [
                'enum' => B2bEnum::EXPERIENCE->value,
                'title' => __('Experiences'),
                'description' => __('Discover how innovation and creativity drive meaningful change')
            ],
            'trips' => [
                'enum' => B2bEnum::CUSTOMIZED->value,
                'title' => __('Customized Trips'),
                'description' => __('Discover how innovation and creativity drive meaningful change')
            ]
        ];

        $typeConfig = $types[$type] ?? abort(404);
        
        $items = $this->b2bService->getByType($typeConfig['enum']);
        $items = $items ? new B2bCollection($items, false) : null;
        $items = collectionToArray($items);

        return view('pages.b2b.list', [
            'items' => $items['data']['experiences'] ?? [],
            'type' => $typeConfig['title'],
            'title' => $typeConfig['title'],
            'description' => $typeConfig['description']
        ]);
    }
}
