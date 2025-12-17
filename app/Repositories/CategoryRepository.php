<?php


namespace App\Repositories;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\DTOs\Common\AbstractDTO;


class CategoryRepository extends Repository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function get(AbstractDTO $dto)
    {
        $categories = $this->getModel()->orderByDesc('created_at');
        return $dto->getIsPaginated() ? $categories->paginate($this->getPaginationLimit($dto->getLimit())) : $categories->get();
    }

    public function getHasExperience(AbstractDTO $dto)
    {
        $query = $this->getModel()
                      ->withCount('experiences')
                      ->whereHas("experiences", function ($query) {
                          $query->active();
                      })
                      ->orderByDesc('created_at');

        return $dto->getIsPaginated() ? $query->paginate($this->getPaginationLimit($dto->getLimit())) : $query->get();
    }
}
