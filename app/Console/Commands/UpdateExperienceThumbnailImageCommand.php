<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;

class UpdateExperienceThumbnailImageCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-experience-thumbnail-image
                            {--width=500 : Width of the thumbnail}
                            {--height=500 : Height of the thumbnail}
                            {--backup : Create backup before processing}
                            {--chunk=50 : Number of records to process at once}
                            {--force : Force the operation without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate new thumbnails with custom dimensions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        if (!$this->option('force')) {
            $this->warn('⚠️  WARNING: This operation will modify existing images. Make sure you have a backup.');
            $this->newLine();

            if (!$this->confirm('Have you made a backup of your images and database?', false)) {
                if ($this->confirm('Would you like to create a backup now?', true)) {
                    $this->createBackup();
                } else {
                    $this->error('Operation cancelled. Please make a backup before proceeding.');
                    return 1;
                }
            }
        }

        $width = $this->option('width');
        $height = $this->option('height');
        $chunkSize = $this->option('chunk');

        $totalCount = DB::table("experience_galleries")
            ->where("is_video", false)
            ->whereNotNull('large_url')
            ->whereNotNull('medium_url')
            ->count();

        if ($totalCount === 0) {
            $this->info('No images found to process.');
            return 0;
        }

        $bar = $this->output->createProgressBar($totalCount);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% -- %message%');
        $this->newLine();
        $this->info("Starting to process {$totalCount} images...");
        $this->newLine();

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        DB::table("experience_galleries")
            ->where("is_video", false)
            ->whereNotNull('large_url')
            ->whereNotNull('medium_url')
            ->whereNotNull('medium_url')
            ->chunkById($chunkSize, function ($chunks) use ($width, $height, &$successCount, &$errorCount, &$errors, $bar) {
                foreach ($chunks as $item) {
                    $bar->setMessage("Processing image ID: {$item->id}");

                    try {
                        if (!Storage::disk('s3')->exists($item->large_url)) {
                            throw new \Exception("Large image not found: {$item->large_url}");
                        }

                        $image = Storage::disk('s3')->get($item->large_url);
                        $this->generateThumbnailImage($image, $item->medium_url, $width, $height);

                        $successCount++;
                    } catch (\Exception $e) {
                        $errorCount++;
                        $errors[] = [
                            'id' => $item->id,
                            'error' => $e->getMessage()
                        ];
                    }

                    $bar->advance();
                }
            });

        $bar->finish();
        $this->newLine(2);

        // Show summary
        $this->info('📊 Processing Complete!');
        $this->table(
            ['Metric', 'Count'],
            [
                ['Total Processed', $totalCount],
                ['Successful', $successCount],
                ['Failed', $errorCount],
            ]
        );

        if ($errorCount > 0) {
            $this->newLine();
            $this->warn('⚠️  Errors encountered:');
            $this->table(
                ['Image ID', 'Error'],
                array_map(fn($error) => [$error['id'], $error['error']], $errors)
            );
        }

        return $errorCount > 0 ? 1 : 0;
    }

    /**
     * Create backup of images and database
     */
    protected function createBackup()
    {
        $this->info('Creating backup...');

        $timestamp = now()->format('Y-m-d_H-i-s');
        $backupPath = "backups/experience_galleries_{$timestamp}";

        // Backup database records
        $galleries = DB::table("experience_galleries")
            ->where("is_video", false)
            ->get();

        Storage::disk('s3')->put(
            "{$backupPath}/database_backup.json",
            json_encode($galleries, JSON_PRETTY_PRINT)
        );

        $bar = $this->output->createProgressBar(count($galleries));
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% -- Backing up images');

        foreach ($galleries as $gallery) {
            try {
                if ($gallery->large_url && Storage::disk('s3')->exists($gallery->large_url)) {
                    $content = Storage::disk('s3')->get($gallery->large_url);
                    Storage::disk('s3')->put("{$backupPath}/images/" . basename($gallery->large_url), $content);
                }
                if ($gallery->medium_url && Storage::disk('s3')->exists($gallery->medium_url)) {
                    $content = Storage::disk('s3')->get($gallery->medium_url);
                    Storage::disk('s3')->put("{$backupPath}/images/" . basename($gallery->medium_url), $content);
                }
            } catch (\Exception $e) {
                $this->warn("Failed to backup image ID {$gallery->id}: {$e->getMessage()}");
            }
            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("✅ Backup created at: {$backupPath}");
        $this->newLine();
    }

    /**
     * Generate thumbnail images with custom dimensions
     *
     * @param string $image
     * @param string $path
     * @param int $width
     * @param int $height
     * @return string
     */
    protected function generateThumbnailImage($image, $mediumPath, $width, $height)
    {
        $manager = new ImageManager(new Driver());
        $originalImage = $manager->read($image);

        // Resize and maintain aspect ratio
//        $originalImage->scaleDown($width, $height);

        $extension = pathinfo($mediumPath, PATHINFO_EXTENSION);

        // Encode with quality setting
        $mediumImageContent = (string)$originalImage->encodeByExtension($extension, quality: 70);

        Storage::disk('s3')->put($mediumPath, $mediumImageContent);

        return $mediumPath;
    }
}
