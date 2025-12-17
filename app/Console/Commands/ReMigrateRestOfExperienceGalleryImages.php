<?php

namespace App\Console\Commands;

use App\Models\Experience;
use Illuminate\Console\Command;
use App\Models\ExperienceGallery;
use Illuminate\Support\Facades\Storage;

class ReMigrateRestOfExperienceGalleryImages extends Command
{
    protected $signature = 'remigrate:rest-of-experience-gallery-images';
    protected $description = 'Move images from ExperienceGallery to Spatie Media Library';

    public function handle()
    {
        $this->info('Starting migration...');

        $galleries = ExperienceGallery::query()
        ->leftJoin('media', function ($join) {
            $join->on('media.model_id', '=', 'experience_galleries.experience_id')
                 ->where('media.model_type', Experience::class)
                 ->whereRaw(
                     "media.file_name = SUBSTRING_INDEX(experience_galleries.medium_url, '/', -1)"
                 );
        })
        ->whereNull('media.id')
        ->get(['experience_galleries.*']);

        foreach ($galleries as $gallery) {
            try {
                if (!$gallery->experience) {
                    $this->warn("Skipping gallery ID {$gallery->id} - Experience not found.");
                    continue;
                }

                if ($gallery->medium_url) {
                    $imagePath = $this->getS3Path($gallery->medium_url);
                    if (Storage::disk('s3')->exists($imagePath)) {
                        $gallery->experience->addMediaFromDisk($imagePath, 's3')
                            ->preservingOriginal()
                            ->withCustomProperties([
                                'is_featured'=> $gallery->is_featured,
                                'is_video'=> $gallery->is_video,
                            ])
                            ->toMediaCollection('experiences_galleries', 's3');

                        $this->info("Migrated original image for gallery ID: {$gallery->id}");
                    } else {
                        $this->warn("Original image not found for gallery ID: {$gallery->id}");
                    }
                }

                // No need to upload the medium_url separately, Spatie will generate the 'thumb' conversion automatically

            } catch (\Exception $e) {
                $this->error("Error migrating gallery ID {$gallery->id}: " . $e->getMessage());
            }
        }

        $this->info('Migration completed successfully.');
    }

    private function getS3Path($url)
    {
        return str_replace(config('filesystems.disks.s3.url'), '', $url);
    }
}
