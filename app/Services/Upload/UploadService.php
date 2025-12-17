<?php

namespace App\Services\Upload;

use App\Repositories\Interfaces\AreaRepositoryInterface;
use App\Repositories\Interfaces\UploadRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class UploadService
{
    public function __construct(private UploadRepositoryInterface $uploadRepository) {}

    public function execute($file, $directory = null)
    {
        $size = $file->getSize();
        $mime_type = $file->getMimeType();

        $path = $file->store("uploads", "s3");
        if ($directory) {
            $path = $file->store("uploads/" . $directory, "s3");
        }

        return $this->uploadRepository->fillAndSave([
            "path"      => $path,
            "size"      => $size,
            "mime_type" => $mime_type,
        ]);
    }
}
