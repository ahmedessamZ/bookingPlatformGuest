<?php

namespace App\Http\Controllers\Api\V1\Host\Configuration;

use App\Enum\HostLanguage;
use App\Http\Resources\Api\V1\Guest\Experience\GetCityResource;
use App\Http\Resources\Common\EnglishProficiencyResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Common\CurrencyResource;
use App\Http\Resources\Common\CountryResource;
use App\Http\Resources\Common\GenderCollection;
use App\Services\Geography\GetCitiesService;
use App\Services\Geography\ListCountriesService;
use App\Services\Geography\ListCurrenciesService;
use Illuminate\Support\Facades\Log;

class LookUpController extends Controller
{
    public $listCountriesService;
    public $listCurrenciesService;

    public function __construct(
        ListCountriesService $listCountriesService,
        ListCurrenciesService $listCurrenciesService,
        public GetCitiesService $getCitiesService
    ) {
        $this->listCountriesService = $listCountriesService;
        $this->listCurrenciesService = $listCurrenciesService;
    }
    function index()
    {
        try {
            $this->listCountriesService->execute();
            $countries = $this->listCountriesService->getData();

            $this->listCurrenciesService->execute();
            $currencies = $this->listCurrenciesService->getData();
            $hostLanguages = HostLanguage::values();

            $this->getCitiesService->execute();
            $cities = $this->getCitiesService->getCities();

            return (new DataResponse([
                'countries' =>  CountryResource::collection($countries),
                'genders' => new GenderCollection(collect([])),
                'currencies' =>  CurrencyResource::collection($currencies),
                'English_levels' =>  EnglishProficiencyResource::collection($hostLanguages),
                'cities' => GetCityResource::collection($cities)
            ]))->toJson();
        } catch (\Throwable $th) {
            Log::error('error in lookUpsController', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.',null,400)))->toJson();
        }
    }
}
