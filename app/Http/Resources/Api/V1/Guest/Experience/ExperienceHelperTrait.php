<?php

namespace App\Http\Resources\Api\V1\Guest\Experience;

use App\Enum\CurrencyType;
use App\Enum\ExperienceType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

trait ExperienceHelperTrait
{
    private function getPriceUnit()
    {
        $type = \request()->type ?? ExperienceType::getType($this->is_full_day_enabled, $this->is_day_use_enabled);
        if ($type == ExperienceType::EXPERIENCE->value) {
            return  __('per person');
        }
        return __('per night');
    }
}
