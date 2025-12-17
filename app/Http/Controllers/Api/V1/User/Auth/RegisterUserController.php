<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\DTOs\User\Auth\CreateVerificationDTO;
use App\DTOs\User\Auth\StoreUserDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\Auth\RegisterUserRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\CheckIfUserExistsService;
use App\Services\User\CreateVerificationService;
use App\Services\User\DeleteUserService;
use App\Services\User\GetAuthService;
use App\Services\User\RegisterUserService;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Response as HTTPResponse;
use Throwable;


class RegisterUserController extends Controller
{
    protected $registerUserService;
    protected $checkIfUserExistsService;
    protected $createVerificationService;
    protected $deleteUserService;
    protected $getAuthService;

    public function __construct(
        RegisterUserService       $registerUserService,
        CheckIfUserExistsService  $checkIfUserExistsService,
        CreateVerificationService $createVerificationService,
        DeleteUserService $deleteUserService,
        GetAuthService $getAuthService
    )
    {
        $this->registerUserService = $registerUserService;
        $this->checkIfUserExistsService = $checkIfUserExistsService;
        $this->createVerificationService = $createVerificationService;
        $this->deleteUserService = $deleteUserService;
        $this->getAuthService = $getAuthService;

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param RegisterUserRequest $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function store(RegisterUserRequest $request): \Illuminate\Http\JsonResponse
    {
        try {
            DB::beginTransaction();
            $dto = new StoreUserDTO($request->all());
            $this->checkIfUserExistsService->setPhone($request->phone)->execute();
            if ($this->checkIfUserExistsService->getUser()) {
                throw new AuthenticationException(__('Account already exists'));
            }
            $this->registerUserService->setDTO($dto)->execute();
            $user = $this->registerUserService->getUser();

            $data = [
                'user_id' => $user->id,
                'type' => UserVerificationTypes::PHONE->value,
                'action' => UserVerificationActions::REGISTER->value
            ];
            $dto = new CreateVerificationDTO($data);

            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();
            $otp = $this->createVerificationService->getOTP();

            // TODO :: Send SMS otp to user
            DB::commit();
            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        } catch (AuthenticationException $e) {
            DB::rollBack();
            return (new ErrorResponse($e->getMessage(),null,Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (\Exception $th) {
            DB::rollBack();
            Log::error('error in RegisterUserController', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function delete()
    {
        try {
            DB::beginTransaction();
            $user = (new GetAuthService())->execute();
            $this->deleteUserService->setId($user->id)->execute();
            DB::commit();
            return (new DataResponse(null, HTTPResponse::HTTP_OK, __('Delete successfully')))->toJson();

        }catch (\Exception $exception){
            DB::rollBack();
            Log::error('error in RegisterUserController delete user method', ['error' => $exception->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();


    }
    }
}
