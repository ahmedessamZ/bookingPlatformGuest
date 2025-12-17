<?php

namespace App\Http\Controllers\Api\V1\User\Profile;

use App\DTOs\User\Notification\UpdateGeneralConfigurationsDto;
use App\DTOs\User\Profile\UpdatePasswordDTO;
use App\DTOs\User\Profile\UpdateProfileDTO;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Auth\UpdatePasswordRequest;
use App\Http\Requests\Api\User\Auth\UpdateProfileRequest;
use App\Http\Requests\Api\User\Notification\UpdateGeneralConfigurationsRequest;
use App\Http\Resources\Api\V1\Guest\User\UserResource;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Notification\UpdateUserGeneralConfigurationsService;
use App\Services\User\GetAuthService;
use App\Services\User\GetAuthUserIdService;
use App\Services\User\GetUserByIdService;
use App\Services\User\UpdatePasswordService;
use App\Services\User\UpdateProfileService;
use Exception;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;

class ProfileController extends Controller
{
    protected $getUserByIdService;
    protected $updateProfileService;
    protected $getAuthUserIdService;
    protected $updatePasswordService;
    protected $updateUserGeneralConfigurationsService;

    public function __construct(
        GetUserByIdService    $getUserByIdService,
        UpdateProfileService  $updateProfileService,
        GetAuthUserIdService  $getAuthUserIdService,
        UpdatePasswordService $updatePasswordService,
        UpdateUserGeneralConfigurationsService $updateUserGeneralConfigurationsService
    )
    {
        $this->getUserByIdService = $getUserByIdService;
        $this->updateProfileService = $updateProfileService;
        $this->getAuthUserIdService = $getAuthUserIdService;
        $this->updatePasswordService = $updatePasswordService;
        $this->updateUserGeneralConfigurationsService = $updateUserGeneralConfigurationsService;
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
            return (new DataResponse((new UserResource($user->refresh()))))->toJson();
        } catch (Exception $th) {
            Log::error('error in get Profile', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }

    function update(UpdateProfileRequest $request)
    {
        try {
            DB::beginTransaction();

            $dto = new UpdateProfileDTO($request->all());

            $user = (new GetAuthService())->execute();

            $this->updateProfileService->setDTO($dto)->setId($user->id)->execute();
            $user = $this->updateProfileService->getUser();

            if (!$user) {
                throw new Exception(__('user_not_found'));
            }
            DB::commit();
            return (new DataResponse((new UserResource($user->refresh()))))->toJson();
        } catch (Exception $th) {
            DB::rollBack();

            Log::error('error in update profile ', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }


    function updatePassword(UpdatePasswordRequest $request)
    {

        try {
            DB::beginTransaction();
            $this->getAuthUserIdService->execute();
            $id = $this->getAuthUserIdService->getUserId();

            if (!$id) {
                throw new AuthenticationException(__('Oops! something went wrong.'));
            }

            $user = (new GetAuthService())->execute();
            if ($user->userIsRegisteredBySocial()) {
                throw new AuthenticationException(__('you_must_log_in_using_your_account', ["social_type" => $user->social_type]));
            }

            $request->merge(['user_id' => $id]);
            $dto = new UpdatePasswordDTO($request->all());
            $this->updatePasswordService->setDTO($dto)->execute();


            if (!$this->updatePasswordService->isSuccess()) {
                throw new Exception(__('Oops! something went wrong.'));
            }
            DB::commit();
            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Password updated successfully')))->toJson();
        } catch (AuthenticationException|Exception $th) {
            DB::rollBack();
            Log::error('error in Profile controller updatePassword method ', ['error' => $th]);
            return (new ErrorResponse($th->getMessage(), null, HTTPResponse::HTTP_BAD_REQUEST))->toJson();
        }
    }


    public function updateGeneralConfiguration(UpdateGeneralConfigurationsRequest $request)
    {

        try {
            DB::beginTransaction();
            $currentUser = (new GetAuthService())->execute();
            $dto = new UpdateGeneralConfigurationsDto($request->only('enable_notifications'));

            $this->updateUserGeneralConfigurationsService->setDto($dto)->setUserId($currentUser->id)->execute();

            DB::commit();
            return (new DataResponse((new UserResource($currentUser->refresh()))))->toJson();
        } catch (Exception $e) {
            DB::rollBack();
            return (new ErrorResponse(__('something went wrong'), null, \Symfony\Component\HttpFoundation\Response::HTTP_BAD_REQUEST))->toJson();
        }

    }
}
