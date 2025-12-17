<?php


namespace App\Repositories;


use App\Models\Configuration;
use App\Repositories\Interfaces\ConfigurationRepositoryInterface;

class ConfigurationRepository extends Repository implements ConfigurationRepositoryInterface
{
    public function __construct(Configuration $model)
    {
        parent::__construct($model);
    }

    /**
     * @param int $app_type
     * @return mixed
     */
    public function getAboutData()
    {
        $about = $this->model
            ->firstOrFail();

        return $about;
    }

    function getKey(string $key)
    {
        return $this->model->get($key);
    }
}
