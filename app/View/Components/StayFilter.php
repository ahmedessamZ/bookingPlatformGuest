<?php

namespace App\View\Components;

use App\DTOs\User\Experience\GetCategoryDto;
use App\Http\Resources\Website\Experience\GetCategoryCollection;
use App\Http\Resources\Website\Geography\GetCitiesCollection;
use App\Services\Experience\GetCategoriesService;
use App\Services\Geography\GetCitiesServiceWithExperiences;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StayFilter extends Component
{
    public $cities_with_stays;
    public $categories;
    public $defaultDate;

    public function __construct(
        public GetCategoriesService $getCategoriesService, 
          public GetCitiesServiceWithExperiences $getCitiesServiceWithExperiences
        ){
        $this->getCities();
        $this->getCategories();
        $this->getDefaultDate();
    }

    public function render(): View|Closure|string
    {
        return view('components.StayPage.stay-filter', [
        ]);
    }

    private function getCities(): void
    {
        $citiesService = $this->getCitiesServiceWithExperiences;
        $citiesService->execute();
        $cities = $citiesService->getCitiesWithStays();
        $citiesCollection = new GetCitiesCollection($cities, false);
        $citiesData = collectionToArray($citiesCollection);
        $this->cities_with_stays = $citiesData['data']['cities'] ?? [];
    }

    private function getCategories(): void
    {
        $dto = new GetCategoryDto(['paginated' => false]);
        $categories = $this->getCategoriesService->setDto($dto)->execute();
        $categoriesCollection = new GetCategoryCollection($categories, false);
        $this->categories = collectionToArray($categoriesCollection)['data']['categories'] ?? [];
    }

    private function getDefaultDate(): void
    {
        $this->defaultDate = now()->format('Y-m-d');
    }
}
