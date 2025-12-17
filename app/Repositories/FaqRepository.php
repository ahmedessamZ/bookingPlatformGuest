<?php


namespace App\Repositories;

use App\Enum\AppTypes;
use App\Enum\FaqTypes;
use App\Models\Faq;
use App\Repositories\Interfaces\FaqRepositoryInterface;

class FaqRepository extends Repository implements FaqRepositoryInterface
{
    public function __construct(Faq $model) { parent::__construct($model); }

    /**
     * @param int $app_type
     * @return mixed
     */
    public function getFaqData()
    {
        $faqs = $this->model->active()
            ->where('slug',FaqTypes::FAQ->value)
            ->oldest()
            ->get();

        return $faqs;
    }

    public function getBySlug(string $slug){
        $faqs = $this->getModel()->active()
            ->where('slug',$slug)
            ->where('app_type', AppTypes::USER_APP->value)
            ->oldest()
            ->get();

        return $faqs;
    }

    public function getBySlugHost(string $slug){
        $faqs = $this->getModel()->active()
            ->where('slug',$slug)
            ->where('app_type', AppTypes::PROVIDER_APP->value)
            ->oldest()
            ->get();

        return $faqs;
    }

}
