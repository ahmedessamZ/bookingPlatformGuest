<?php

namespace App\Repositories\Interfaces;

use App\DTOs\Common\AbstractDTO;
use App\DTOs\Host\Experience\StepFour\UpdateStepFourDTO;
use App\DTOs\Host\Experience\StepTwo\UpdateStepTwoDTO;
use App\DTOs\User\Experience\UpdateExperienceFavouriteDTO;
use Illuminate\Database\Eloquent\Model;

interface ExperienceRepositoryInterface extends RepositoryInterface
{
    /**
     * @param int $app_type
     * @return mixed
     */
    public function allExperienceData();

    /**
     * show the record with the given unique_id
     * @param int $unique_id
     */
    public function findByUniqueIdWithRate($unique_id);

    public function findWithRate($id);

    public function showExperience($id);

    public function user_all();

    public function filter($request);


    public function create_only($request);

    public function update_with_media($request);

    public function bookingRequests();

    public function getBookings();

    public function similarExperiences($id, $limit);

    public function showExperienceBySlug($slug);

    public function showExperienceByUnique_id($unique_id);

    public function checkTitlesIsExists($title_en, $title_ar, $id);

    public function getTopRated(AbstractDTO $dto);
    public function getFeatured(AbstractDTO $dto);

    public function findExperience(AbstractDTO $dto, string $id);

    public function findSimilarExperiences($id, $limit);
    public function updateFavourite(UpdateExperienceFavouriteDTO $dto): bool;
    public function getExperienceReviews(AbstractDTO $dto, string $experience_id);



    public function addExperienceViewed(?string $experience_id): void;

    public function getMinPrice();
    public function getMaxPrice();

    public function syncCategories($experience, array $getCategoryIds);

    public function syncExperienceAmenities($experience, array $serviceData);
    public function updateSecondStep(UpdateStepTwoDTO $dto, string $id);

    public function updateStepFour(UpdateStepFourDTO $dto, string $id);


    public function findWithDrafts($id);

    public function getExperienceDetails(string $id):Model;

    public function getHostExperiences(AbstractDTO $dto, \App\Filters\Filters $filters);

    public function syncExperienceSpecificDates($experience, array $specific_dates);

}
