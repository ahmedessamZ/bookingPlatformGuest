<?php

namespace App\Http\Controllers\Api\V1\Host\Experience;

use App\DTOs\Host\Experience\GetExperienceDto;
use App\DTOs\Host\Experience\StepFive\UpdateExperienceStepFiveDto;
use App\DTOs\Host\Experience\StepFour\UpdateStepFourDTO;
use App\DTOs\Host\Experience\StepOne\StoreExperienceStepOneDto;
use App\DTOs\Host\Experience\StepOne\UpdateExperienceStepOneDto;
use App\DTOs\Host\Experience\StepThree\UpdateExperienceStepThreeDto;
use App\DTOs\Host\Experience\StepTwo\UpdateStepTwoDTO;
use App\Filters\ExperienceFilters;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Host\Experience\GetExperienceDetailsRequest;
use App\Http\Requests\Api\Host\Experience\StoreExperienceStepOneRequest;
use App\Http\Requests\Api\Host\Experience\UpdateExperienceStepFiveRequest;
use App\Http\Requests\Api\Host\Experience\UpdateExperienceStepOneRequest;
use App\Http\Requests\Api\Host\Experience\UpdateExperienceStepThreeRequest;
use App\Http\Requests\Api\Host\Experience\UpdateSecondStepRequest;
use App\Http\Requests\Api\Host\Experience\UpdateStepFourRequest;
use App\Http\Resources\Api\V1\Host\Experience\GetExperienceDetailsResource;
use App\Http\Requests\Api\User\Experience\GetExperiencesRequest;
use App\Http\Resources\Api\V1\Host\Experience\GetExperienceCollection;
use App\Http\Responses\DataResponse;
use App\Http\Responses\ErrorResponse;
use App\Services\Experience\GetExperienceByIdService;
use App\Services\Experience\GetExperienceDetailsService;
use App\Services\Experience\GetHostExperiencesService;
use App\Services\Experience\StoreExperienceStepOneService;
use App\Services\Experience\UpdateExperienceStepFiveService;
use App\Services\Experience\UpdateExperienceStepFourService;
use App\Services\Experience\UpdateExperienceStepOneService;
use App\Services\Experience\UpdateExperienceStepThreeService;
use App\Services\Experience\UpdateExperienceStepTwoService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ExperienceController extends Controller
{

    protected $storeExperienceService;
    protected $updateExperienceService;
    private $updateExperienceStepThreeService;
    private $updateExperienceStepFiveService;
    private $updateExperienceSecondStepService;
    private $updateExperienceStepFourService;
    private $getHostExperienceService;
    private $getExperienceDetailsService;


    public function __construct(
        StoreExperienceStepOneService $storeExperienceService,
        UpdateExperienceStepThreeService $updateExperienceStepThreeService,
        UpdateExperienceStepFiveService $updateExperienceStepFiveService,
        UpdateExperienceStepTwoService $updateExperienceSecondStepService,
        UpdateExperienceStepFourService $updateExperienceStepFourService,
        UpdateExperienceStepOneService   $updateExperienceService,
        GetHostExperiencesService   $getHostExperienceService,
        GetExperienceDetailsService $getExperienceDetailsService

    )
    {
        $this->storeExperienceService = $storeExperienceService;
        $this->updateExperienceStepThreeService = $updateExperienceStepThreeService;
        $this->updateExperienceStepFiveService = $updateExperienceStepFiveService;
        $this->updateExperienceSecondStepService = $updateExperienceSecondStepService;
        $this->updateExperienceStepFourService = $updateExperienceStepFourService;
        $this->updateExperienceService = $updateExperienceService;
        $this->getExperienceDetailsService = $getExperienceDetailsService;
        $this->getHostExperienceService = $getHostExperienceService;
    }

    /**
     * @param $request
     * @return JsonResponse
     */
    public function index(GetExperiencesRequest $request): JsonResponse
    {
        try {
            $request->merge(['paginated' => true]);
            $experienceDto = new GetExperienceDTO($request->only('paginated', 'filters','search'));
            $filters = new ExperienceFilters($request);

            $experiences = $this->getHostExperienceService->setFilters($filters)->setDto($experienceDto)->execute();
            return (new DataResponse(new GetExperienceCollection($experiences, $experienceDto->getIsPaginated())))->toJson();
        } catch (Throwable $exception) {
            Log::error('error', ['message' => $exception]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    /**
     * Create a new experience
     *
     * @param StoreExperienceStepOneRequest $request
     * @return JsonResponse
     */
    public function storeStepOne(StoreExperienceStepOneRequest $request): JsonResponse
    {
        try {
            $dto = new StoreExperienceStepOneDto($request->all());
            $experience = $this->storeExperienceService->setDTO($dto)->execute();

            return (new DataResponse(
                data: ['experience_id' => $experience->id]
            ))->toJson();
        } catch (Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    /**
     * @param UpdateSecondStepRequest $request
     * @param string $id
     * @return JsonResponse
     */
    public function updateStepTwo(UpdateSecondStepRequest $request, string $id): JsonResponse
    {
        try {
            $dto = new UpdateStepTwoDTO($request->validated());
            $this->updateExperienceSecondStepService->setDTO($dto)->setId($id)->execute();

            return (new DataResponse(null,message: __('updated Successfully')))->toJson();
        }catch (ConnectionException $exception) {
            Log::error('ConnectionException', ['message' => $exception->getMessage()]);
            return (new ErrorResponse($exception->getMessage(), null, Response::HTTP_BAD_REQUEST))->toJson();
        }catch (Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }

    }

    /**
     * Create a new experience (UpdateExperienceStepThreeRequest)
     *
     * @param UpdateExperienceStepThreeRequest $request
     * @param string $experience_id
     * @return JsonResponse
     */
    public function updateStepThree(UpdateExperienceStepThreeRequest $request, string $experience_id): JsonResponse
    {
        try {
            $dto = new UpdateExperienceStepThreeDto($request->all());
            $experience = $this->updateExperienceStepThreeService->setExperienceId($experience_id)->setDTO($dto)->execute();

            return (new DataResponse(
                data: ['experience_id' => $experience->id]
            ))->toJson();
        } catch (Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    /**
     * Create a new experience (UpdateExperienceStepThreeRequest)
     *
     * @param UpdateExperienceStepFiveRequest $request
     * @param string $experience_id
     * @return JsonResponse
     */
    public function updateStepFive(UpdateExperienceStepFiveRequest $request, string $experience_id): JsonResponse
    {
        try {
            $dto = new UpdateExperienceStepFiveDto($request->all());
            $experience = $this->updateExperienceStepFiveService->setExperienceId($experience_id)->setDTO($dto)->execute();

            return (new DataResponse(
                data: ['experience_id' => $experience->id]
            ))->toJson();
        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    /**
     * Create a new experience
     *
     * @param UpdateExperienceStepOneRequest $request
     * @return JsonResponse
     */
    public function updateStepOne(UpdateExperienceStepOneRequest $request, string $experience_id): JsonResponse
    {
        try {
            $dto = new UpdateExperienceStepOneDto($request->all());
            $experience = $this->updateExperienceService->setExperienceId($experience_id)->setDTO($dto)->execute();

            return (new DataResponse(
                data: ['experience_id' => $experience->id]
            ))->toJson();
        } catch (Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function updateStepFour(UpdateStepFourRequest $request, string $id): JsonResponse
    {
        try {
            $dto = new UpdateStepFourDTO($request->validated());
            $this->updateExperienceStepFourService->setDTO($dto)->setId($id)->execute();

            return (new DataResponse(null, message: __('updated Successfully')))->toJson();

        } catch (Throwable $exception) {

            Log::error('error', ['message' => $exception->getMessage()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }

    public function show(GetExperienceDetailsRequest $request, string $id): JsonResponse
    {
        try {
            $this->getExperienceDetailsService->setId($id)->execute();
            $experience = $this->getExperienceDetailsService->getExperience();
            $resource = new GetExperienceDetailsResource($experience);

            return (new DataResponse(
                data: $resource
            ))->toJson();
        } catch (Throwable $exception) {
            Log::error('error', ['message' => $exception->getMessage(), "trace" => $exception->getTrace()]);
            return (new ErrorResponse(__('something went wrong'), null, Response::HTTP_BAD_REQUEST))->toJson();
        }
    }
}
