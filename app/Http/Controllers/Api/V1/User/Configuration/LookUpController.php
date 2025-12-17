<?php

namespace App\Http\Controllers\Api\V1\User\Configuration;

use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\Common\CurrencyResource;
use App\Http\Resources\Common\CountryResource;
use App\Http\Resources\Common\GenderCollection;
use App\Services\Geography\ListCountriesService;
use App\Services\Geography\ListCurrenciesService;
use Illuminate\Support\Facades\Log;

class LookUpController extends Controller
{
    public $listCountriesService;
    public $listCurrenciesService;

    public function __construct(
        ListCountriesService $listCountriesService,
        ListCurrenciesService $listCurrenciesService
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

            return (new DataResponse([
                'countries' =>  CountryResource::collection($countries),
                'genders' => new GenderCollection(collect([])),
                'currencies' =>  CurrencyResource::collection($currencies)
            ]))->toJson();
        } catch (\Throwable $th) {
            Log::error('error in lookUpsController', ['error' => $th]);
            return (new ErrorResponse(__('Oops! something went wrong.',null,400)))->toJson();
        }
    }
}
