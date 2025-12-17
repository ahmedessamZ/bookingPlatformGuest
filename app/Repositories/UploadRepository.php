<?php


namespace App\Repositories;

use App\Models\Upload;
use App\Repositories\Interfaces\UploadRepositoryInterface;

class UploadRepository extends Repository implements UploadRepositoryInterface
{
    public function __construct(Upload $model) { parent::__construct($model); }
}
