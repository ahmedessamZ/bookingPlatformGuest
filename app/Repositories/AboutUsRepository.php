<?php


namespace App\Repositories;


use App\Models\AboutUs;
use App\Repositories\Interfaces\AboutUsRepositoryInterface;

class AboutUsRepository extends Repository implements AboutUsRepositoryInterface
{
    public function __construct(AboutUs $model) { parent::__construct($model); }

    /**
     * @param int $app_type
     * @return mixed
     */
    public function getAboutUs()
    {
      return $this->model->active()->limit(5)->orderBy('sort','asc')->get();
    }

}
