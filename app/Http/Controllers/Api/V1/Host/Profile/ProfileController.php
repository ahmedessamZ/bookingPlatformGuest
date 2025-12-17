<?php

namespace App\Http\Controllers\Api\V1\Host\Profile;

use App\DTOs\Host\Notification\UpdateGeneralConfigurationsDto;
use App\DTOs\Host\Profile\UpdateProfileDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Notification\UpdateGeneralConfigurationsRequest;
use App\Http\Requests\Api\Host\Profile\UpdateProfileRequest;
use App\Http\Resources\Api\V1\Host\Profile\HostResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Notification\UpdateUserGeneralConfigurationsService;
use App\Services\User\GetAuthService;
use App\Services\User\GetAuthUserIdService;
use App\Services\User\GetUserByIdService;
use App\Services\User\UpdateOrStoreHostLanguageService;
use App\Services\User\UpdatePasswordService;
use App\Services\User\UpdateHostProfileService;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class ProfileController extends Controller
{
    protected $getUserByIdService;
    protected $updateHostProfileService;
    protected $getAuthUserIdService;
    protected $updatePasswordService;
    protected $updateUserGeneralConfigurationsService;
    protected $hostLanguageService;

    public function __construct(
        GetUserByIdService    $getUserByIdService,
        UpdateHostProfileService $updateHostProfileService,
        GetAuthUserIdService  $getAuthUserIdService,
        UpdatePasswordService $updatePasswordService,
        UpdateUserGeneralConfigurationsService $updateUserGeneralConfigurationsService,
        UpdateOrStoreHostLanguageService $hostLanguageService,
    )
    {
        $this->getUserByIdService = $getUserByIdService;
        $this->updateHostProfileService = $updateHostProfileService;
        $this->getAuthUserIdService = $getAuthUserIdService;
        $this->updatePasswordService = $updatePasswordService;
        $this->updateUserGeneralConfigurationsService = $updateUserGeneralConfigurationsService;
        $this->hostLanguageService = $hostLanguageService;
    }

    function index()
    {
        try {
            $this->getAuthUserIdService->execute();
            $id = $this->getAuthUserIdService->getUserId();
            if (!$id) {
                throw new Exception(__('user_not_found'));
            }
            $this->getUserByIdService->setUserId($id)->execute();
            $user = $this->getUserByIdService->getUser();
            return (new DataResponse((new HostResource($user->refresh()))))->toJson();
        } catch (Exception $th) {
            Log::error('error in get Profile', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function updateGeneralConfiguration(UpdateGeneralConfigurationsRequest $request)
    {
        try {
            $currentUser = (new GetAuthService())->execute();
            $dto = new UpdateGeneralConfigurationsDto($request->only('enable_notifications'));
            $this->updateUserGeneralConfigurationsService->setDto($dto)->setUserId($currentUser->id)->execute();
            return (new DataResponse((new HostResource($currentUser->refresh()))))->toJson();
        } catch (Exception $e) {
            Log::error("updateGeneralConfiguration | " . $e->getMessage(), $e->getTrace());
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    function update(UpdateProfileRequest $request)
    {
        try {
            $dto = new UpdateProfileDTO($request->all());
            $user = (new GetAuthService())->execute();

            $this->updateHostProfileService->setDTO($dto)->setId($user->id)->execute();
            $user = $this->updateHostProfileService->getUser();

            if ($dto->getEnglishLevel()) {
                $this->hostLanguageService->setUserId($user->id)->setLevel($dto->getEnglishLevel())->execute();
            }

            if (!$user) {
                throw new Exception(__('user_not_found'));
            }

            return (new DataResponse((new HostResource($user->refresh()))))->toJson();
        } catch (Exception $th) {
            Log::error('error in update profile ', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }

}
