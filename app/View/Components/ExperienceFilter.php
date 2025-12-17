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

class ExperienceFilter extends Component
{
    public array $cities_with_experiences;
    public array $categories;
    public string $defaultDate;

    public function __construct(
        public GetCategoriesService $getCategoriesService,
        public GetCitiesServiceWithExperiences $getCitiesServiceWithExperiences
    ) {
        $this->getCities();
        $this->getCategories();
        $this->getDefaultDate();
    }

    public function render(): View|Closure|string
    {
        return view('components.ExperiencePage.experience-filter');
    }

    private function getCities(): void
    {
        $citiesService = $this->getCitiesServiceWithExperiences;
        $citiesService->execute();
        $cities = $citiesService->getCitiesWithExperiences();
        $citiesCollection = new GetCitiesCollection($cities, false);
        $citiesData = collectionToArray($citiesCollection);
        $this->cities_with_experiences = $citiesData['data']['cities'] ?? [];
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
