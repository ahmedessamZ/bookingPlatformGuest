<?php

namespace App\Http\Controllers;

use App\Http\Requests\Website\Reviews\StoreReviewRequest;
use App\Http\Resources\Website\Experience\GetExperienceCollection;
use App\Http\Resources\Website\Experience\GetExperienceDetailsResource;
use App\Models\Rate;
use App\Services\Experience\GetExperienceByIdService;
use App\Services\Experience\GetSuggestedExperiencesService;
use App\Services\Response\WebSuccessResponse;
use App\Services\Response\WebErrorResponse;
use Illuminate\Contracts\View\View;
use App\Services\Experience\GetExperienceDatesService;
use App\Services\User\GetUserByPhoneService;
use App\DTOs\User\Booking\GetBookingDatesDto;
use App\Enum\ExperienceType;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class ExperienceController extends BaseController
{
    protected string $viewPath = 'pages.experiences';

    // constructor
    public function __construct(
        public GetExperienceByIdService $getExperienceByIdService,
        public GetSuggestedExperiencesService $getSuggestedExperiencesService,
        public GetExperienceDatesService $GetExperienceDatesService,
        public GetUserByPhoneService $getUserByPhoneService,
    ) {}

    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function show($id)
    {
        $experience = $this->getExperienceByIdService->setExperienceUniqueId($id)->execute();

        $datesDto = new GetBookingDatesDto([
            'experience_id' => $experience->id,
            'start_date' => Carbon::now()->format('Y-m-d'),
            'end_date' => Carbon::now()->addMonths(12)->format('Y-m-d'),
            'available_days' => true,
            'type' => ExperienceType::getType($experience->is_full_day_enabled, $experience->is_day_use_enabled),
        ]);

        $dates = $this->GetExperienceDatesService->setDto($datesDto)->execute();
        $experienceDates = collect($dates)->pluck('date')->toArray();

        $experienceResource = new GetExperienceDetailsResource($experience);

        $experienceData = collectionToArray($experienceResource);

        $experiencesData = $experienceData['data'] ?? [];

        $similarExperiences = $this->getSuggestedExperiencesService->setExperienceId($experience->id)->execute();
        $similarExperiencesCollection = new GetExperienceCollection($similarExperiences, false);

        $similarExperiencesData = collectionToArray($similarExperiencesCollection);

        $similarExperiencesData = $similarExperiencesData['data']['experiences'] ?? [];


        return $this->view($this->viewPath . '.show', [
            'experience' => $experiencesData,
            'similarExperiences' => $similarExperiencesData,
            'experienceDates' => $experienceDates,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function addReview($id, StoreReviewRequest $request): JsonResponse
    {
        $phoneNumber = $request->phone;
        // TODO; Refactor$booking
        try {
            $experience = $this->getExperienceByIdService->setExperienceId($id)->execute();
            
            if(!authUser()?->id){
                $user = $this->getUserByPhoneService->setUserPhone($phoneNumber)->execute();
                $userId = $user?->id;
            }else{
                $userId = authUser()?->id;
            }
            
            $review = Rate::create([
                'user_id' => $userId,
                'ratable_type' => 'Experience',
                'ratable_id' => $id,
                'rate' => $request->rate,
                'description' => $request->review
            ]);
    
            if ($request->images) {
                foreach ($request->images as $image) {
                    $review->addMedia($image)->toMediaCollection('image');
                }
            }
    
            return (new WebSuccessResponse(
                message: __('Review added successfully, and will be available after Booking Review'),
                hasRedirect: true,
                url: route('experiences.show', $experience->unique_id),
            ))->toResponse();
        } catch (\Exception $exception) {
            return (new WebErrorResponse(
                message: __('User Not found'),
                hasRedirect: false,
                url: null,
            ))->toResponse();
        }
    }
}
