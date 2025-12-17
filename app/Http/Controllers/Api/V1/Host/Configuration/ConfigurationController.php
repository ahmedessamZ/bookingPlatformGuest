<?php

namespace App\Http\Controllers\Api\V1\Host\Configuration;

use App\DTOs\User\Configuration\GetConfigurationDTO;
use App\Enum\AppTypes;
use App\Services\Configuration\GetConfigurationsService;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use Exception;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ConfigurationController extends Controller
{

    private GetConfigurationsService $getConfigurationsService;

    public function __construct(
        GetConfigurationsService $getConfigurationsService
    )
    {
        $this->getConfigurationsService = $getConfigurationsService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return JsonResponse
     */
    public function index()
    {

        try {
            $dto = new GetConfigurationDTO(
                ['platform' => request()->header('Platform'), 'version' => request()->header('Version'), 'type' => AppTypes::PROVIDER_APP->value]
            );

            $configuration = $this->getConfigurationsService->setDto($dto);

            return (new DataResponse([
                "force_update" => [
                    "min_version" => $configuration->getForceUpdate()->minVersion(),
                    "has_update" => $configuration->getForceUpdate()->hasUpdate(),
                ],
                "contact_info" => [
                    "phone" => $configuration->getContactInfo('phone')->getPhone(),
                    "email" => $configuration->getContactInfo('email')->getEmail(),
                    "address" => $configuration->getContactInfo('address')->getAddress(),
                    "whatsapp" => $configuration->getContactInfo("whatsapp_number")->getWhatsapp()
                ],
                "country_config" => [
                    "initial_country" => "SA",
                    "initial_currency" => [
                        "id" => Str::uuid()->toString(),
                        "name" => __("Saudi Ryal"),
                        "code" => "sar"
                    ],
                    "exclude" => []
                ],
                "registration" => $configuration->getRegistrationLinks(),
                "show_switch_button"   => (bool)env("SHOW_SWITCH_BUTTON", false),
            ]))->toJson();

        } catch (Exception $exception) {
            Log::error('get Configuration exception', ['exception' => $exception->getMessage()]);
            return (new ErrorResponse( $exception->getMessage(),  $exception->getCode()))->toJson();
        }
    }
}
