<?php

namespace App\Http\Controllers\Api\V1\Host\Auth;

use App\DTOs\Host\Auth\StoreHostDTO;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Enum\UserVerificationActions;
use App\Enum\UserVerificationTypes;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Auth\RegisterHostRequest;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\User\CheckIfUserExistsService;
use App\Services\User\CreateVerificationService;
use App\Services\User\GenerateVerificationUrlService;
use App\Services\User\RegisterHostService;
use App\Services\User\UpdateOrStoreHostLanguageService;
use Exception;
use Filament\Notifications\Auth\VerifyEmail;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RegisterHostController extends Controller
{

    public function __construct(
        public RegisterHostService              $registerHostService,
        public CheckIfUserExistsService         $checkIfUserExistsService,
        public createVerificationService        $createVerificationService,
        public GenerateVerificationUrlService   $generateVerificationUrlService,
        public UpdateOrStoreHostLanguageService $hostLanguageService
    )
    {
    }

    /**
     * @param RegisterHostRequest $request
     * @return JsonResponse
     * @throws Throwable
     */
    public function store(RegisterHostRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $dto = new StoreHostDTO($request->all());
            $this->checkIfUserExistsService->setPhone($request->phone)->execute();
            if ($this->checkIfUserExistsService->getUser()) {
                throw new AuthenticationException(__('Account already exists'));
            }
            $this->registerHostService->setDTO($dto)->execute();
            $user = $this->registerHostService->getUser();

            // Store English Proficiency level
            $this->hostLanguageService->setUserId($user->id)->setLevel($dto->getEnglishLevel())->execute();

            DB::commit();

            //  Generate token and OTP
            $data = [
                'user_id' => $user->id,
                'type' => UserVerificationTypes::PHONE->value,
                'action' => UserVerificationActions::REGISTER->value
            ];
            $dto = new CreateVerificationDTO($data);
            $this->createVerificationService->setDTO($dto)->execute();
            $token = $this->createVerificationService->getToken();

            // Generate verification link and notify
//            $this->generateVerificationUrlService->setUser($user)->execute();


            return (new DataResponse([
                'verification_token' => $token
            ]))->toJson();
        } catch (AuthenticationException $e) {
            DB::rollBack();
            return (new ErrorResponse($e->getMessage(), null, Response::HTTP_BAD_REQUEST
            ))->toJson();
        } catch (Exception $th) {
            DB::rollBack();
            Log::error('error in RegisterHostController', ['error' => $th->getTrace()]);
            return (new ErrorResponse(__('Oops! something went wrong.'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

}
