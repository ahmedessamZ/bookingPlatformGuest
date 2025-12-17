<?php

namespace App\View\Components;

use App\DTOs\User\Experience\GetReviewsDTO;
use App\Http\Resources\Website\Experience\ExperienceReviewsResource;
use App\Http\Resources\Website\Experience\GetExperienceDetailsResource;
use App\Services\Experience\GetExperienceByIdService;
use App\Services\Experience\GetExperienceReviewsService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ClientReviews extends Component
{
    public function __construct(
        public string $experienceId,
        public GetExperienceReviewsService $getExperienceReviewsService,
        public GetExperienceByIdService $getExperienceByIdService
    ) {}

    public function render(): View|Closure|string
    {
        $reviewsDto = new GetReviewsDTO(['paginated' => false]);

        $reviews = $this->getExperienceReviewsService->setExperienceId($this->experienceId)->setDto($reviewsDto)->execute();

        $reviews = ExperienceReviewsResource::collection($reviews);

        $reviews = collectionToArray($reviews);

        $reviews = $reviews['data'] ?? [];

        // get experiences details
        $experience = $this->getExperienceByIdService->setExperienceId($this->experienceId)->execute();

        $experienceResource = new GetExperienceDetailsResource($experience);

        $experienceData = collectionToArray($experienceResource);

        $experience = $experienceData['data'] ?? [];

        return view('components.ExperienceDetails.client-reviews', compact(
            'reviews',
            'experience'
        ));
    }
}
