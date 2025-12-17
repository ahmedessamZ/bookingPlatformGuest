<?php

namespace App\Http\Controllers;

use App\DTOs\User\Experience\GetExperienceDto;
use App\Filters\ExperienceFilters;
use App\Http\Resources\Website\Experience\GetExperienceCollection;
use App\Services\Experience\GetExperiencesService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FilterController extends BaseController
{
    public function __construct(public GetExperiencesService $getExperiencesService)
    {
        parent::__construct();
    }

    public function experienceSearch(Request $request): view
    {
        $this->mergeFilters($request);
        $data = $this->getExperiencesData($request);

        return view('pages.experiences.experiences', [
            'experiences' => $data['experiences'] ?? [],
            'pagination'  => $data['pagination'] ?? [],
            'paginationRoute' => 'experience',
            'pageTitle' => __('Experience Page'),
        ]);
    }

    public function staySearch(Request $request): view
    {
        $this->mergeFilters($request);
        $data = $this->getExperiencesData($request);
        return view('pages.experiences.experiences', [
            'experiences' => $data['experiences'] ?? [],
            'pagination'  => $data['pagination'] ?? [],
            'paginationRoute' => 'stay',
            'pageTitle' => __('Stay Page'),
        ]);
    }

    private function getExperiencesData($request): array
    {
        $filters = new ExperienceFilters($request);
        $experiences = $this->getExperiencesService->setFilters($filters)->setDto(new GetExperienceDTO([]))->execute();
        // $experiences->load('category');
        $experiencesCollection = new GetExperienceCollection($experiences, true);
        $experiencesData = collectionToArray($experiencesCollection);

        return $experiencesData['data'] ?? [];
    }

    private function mergeFilters($request): void
    {
        $filters = ['city_id' => $request->input('city_id'),];

        if ($request->filled('date')) {
            $dates = explode(' to ', $request->input('date'));
            $filters['check_in'] = Carbon::parse($dates[0])->format('Y-m-d');
            if (isset($dates[1])) {
                $filters['check_out'] =  Carbon::parse($dates[1])->format('Y-m-d');
            }
        }

        $request->merge( ['filters' => $filters ]);
    }
}
