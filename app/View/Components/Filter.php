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

class Filter extends Component
{
    public $tabs;
    public $cities_with_experiences;
    public $cities_with_stays;
    public $categories;
    public $showTabs;
    public $padding;
    public $topPadding;
    public $defaultDate;
    public $defaultTab;

    public function __construct(
        public GetCategoriesService $getCategoriesService,
        public GetCitiesServiceWithExperiences $getCitiesServiceWithExperiences,
        $showTabs = true,
        $padding = true,
        $topPadding = true,
        $defaultDate = null,
        $defaultTab = 'experience',
    ) {
        $this->showTabs = $showTabs;
        $this->padding = $padding;
        $this->topPadding = $topPadding;
        $this->defaultDate = $defaultDate;
        $this->defaultTab = $defaultTab;

        $citiesService = $this->getCitiesServiceWithExperiences;
        $citiesService->execute();
        $cities_with_experiences = $citiesService->getCitiesWithExperiences();
        $cities_with_stays = $citiesService->getCitiesWithStays();

        $citiesCollection1 = new GetCitiesCollection($cities_with_experiences, false);
        $citiesData1 = collectionToArray($citiesCollection1);
        $this->cities_with_experiences = $citiesData1['data']['cities'] ?? [];

        $citiesCollection2 = new GetCitiesCollection($cities_with_stays, false);
        $citiesData2 = collectionToArray($citiesCollection2);
        $this->cities_with_stays = $citiesData2['data']['cities'] ?? [];

        $dto = new GetCategoryDto(['paginated' => false]);
        $categories = $this->getCategoriesService->setDto($dto)->execute();
        $categoriesCollection = new GetCategoryCollection($categories, false);
        $categoriesData = collectionToArray($categoriesCollection);
        $this->categories = $categoriesData['data']['categories'] ?? [];

        $this->tabs = [
            'experience' => 'Experience',
            'stay' => 'Stay',
        ];
    }

    public function render(): View|Closure|string
    {
        return view('components.general.filter', [
            'tabs' => $this->tabs,
            'cities' => $this->cities_with_experiences,
            'citiesWithExperiences' => $this->cities_with_experiences,
            'citiesWithStays' => $this->cities_with_stays,
            'categories' => $this->categories,
            'showTabs' => $this->showTabs,
            'defaultDate' => $this->defaultDate,
            'defaultTab' => $this->defaultTab,
            'padding' => $this->padding,
            'topPadding' => $this->topPadding
        ]);
    }
}
