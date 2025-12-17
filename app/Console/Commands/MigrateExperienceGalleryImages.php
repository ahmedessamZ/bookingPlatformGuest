<?php

namespace App\Console\Commands;

use App\Models\Experience;
use Illuminate\Console\Command;
use App\Models\ExperienceGallery;
use Illuminate\Support\Facades\Storage;

class MigrateExperienceGalleryImages extends Command
{
    protected $signature = 'migrate:experience-gallery-images';
    protected $description = 'Move images from ExperienceGallery to Spatie Media Library';

    public function handle()
    {
        $this->info('Starting migration...');

        $galleries = ExperienceGallery::all();
        foreach ($galleries as $gallery) {
            try {
                if (!$gallery->experience) {
                    $this->warn("Skipping gallery ID {$gallery->id} - Experience not found.");
                    continue;
                }

                // Move original image to Spatie Media Library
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
