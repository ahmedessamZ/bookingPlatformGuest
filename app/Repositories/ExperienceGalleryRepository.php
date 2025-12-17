<?php


namespace App\Repositories;

use App\DTOs\Host\Experience\StepFive\UpdateExperienceStepFiveDto;
use App\Models\ExperienceGallery;
use App\Repositories\Interfaces\ExperienceGalleryRepositoryInterface;


class ExperienceGalleryRepository extends Repository implements ExperienceGalleryRepositoryInterface
{
    public function __construct(ExperienceGallery $model)
    {
        parent::__construct($model);
    }

    public function store($experience, UpdateExperienceStepFiveDto $dto)
    {
        $currentMedia = [];
        $newMedia = [];
        $experienceMedia = $experience->getMedia("experiences_galleries");
        foreach ($dto->getImages() as $image) {
            if ($media = $experienceMedia->where("file_name", basename($image["path"]))->first()) {
                $currentMedia[] = $media;
                $media->setCustomProperty('is_featured', $image['is_featured']);
                $media->save();
            }else {
                $newMedia[] = $image;
            }
        }
        if ($video = $dto->getVideo()) {
            if ($videoMedia = $experienceMedia->where("file_name", basename($video))->first()) {
                $currentMedia[] = $videoMedia;
            }
        }
        //clear old images
        $experience->clearMediaCollectionExcept('experiences_galleries', $currentMedia);
        foreach ($newMedia as $image){
            if (isVideo($image['path'])) {
                $experience->addMediaFromDisk(getVideoPathFromUrl($image['path']), "s3")
                    ->withCustomProperties(['is_featured' => false, 'is_video' => true])
                    ->toMediaCollection('experiences_galleries');
            }else {
                $experience->addMediaFromUrl($image['path'])
                    ->withCustomProperties(['is_featured' => $image['is_featured']])
                    ->toMediaCollection('experiences_galleries');
            }
        }

        if ($video = $dto->getVideo()) {
            if (!$experienceMedia->where("file_name", basename($video))->first()) {
                $experience->addMediaFromDisk(getVideoPathFromUrl($video), "s3")
                    ->withCustomProperties(['is_featured' => false, 'is_video' => true])
                    ->toMediaCollection('experiences_galleries');
            }
        }
    }
}
