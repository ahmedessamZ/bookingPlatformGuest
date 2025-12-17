<?php

namespace App\Services\SEO;

use App\Enum\SeoTypes;
use App\Repositories\SeoRepository;

class GetSeoPageService
{
    public function __construct(private SeoRepository $seoRepository)
    {

    }

    public function getRefundPage()
    {
        return $this->seoRepository->getSeoData(SeoTypes::REFUND_POLICY->value);
    }
}
