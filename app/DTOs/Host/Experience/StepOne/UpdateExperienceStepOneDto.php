<?php

namespace App\DTOs\Host\Experience\StepOne;

use App\DTOs\Common\AbstractDTO;
use App\Enum\ExperienceSteps;
use Illuminate\Support\Str;

class UpdateExperienceStepOneDto extends AbstractDTO
{

    protected string $unit_type;
    protected string $view_type;
    protected array $category_ids;
    protected string $title_ar;
    protected string $title_en;
    protected string $slug_ar = "";
    protected string $slug_en ="";

    const CURRENT_STEP = ExperienceSteps::STEP_ONE;

    final public function toArray(): array
    {
        return [
            "title_ar" => $this->title_ar,
            "title_en" => $this->title_en,
            "unit_type" => $this->unit_type,
            "view_type" => $this->view_type,
            "category_ids" => $this->category_ids,
            "slug_ar" => Str::slug($this->title_ar),
            "slug_en" => Str::slug($this->title_en),
        ];
    }

    public function getUnitType(): string
    {
        return $this->unit_type;
    }

    public function getViewType(): string
    {
        return Str::upper($this->view_type);
    }

    public function getCategoryIds(): array
    {
        return $this->category_ids;
    }

    public function getTitleAr(): string
    {
        return $this->title_ar;
    }

    public function getTitleEn(): string
    {
        return $this->title_en;
    }

    public function getSlugAr(): string
    {
        return $this->slug_ar;
    }

    public function getSlugEn(): string
    {
        return $this->slug_en;
    }

    public function getCurrentStep()
    {
        return self::CURRENT_STEP;
    }


    final protected function map(array $data): bool
    {
        $this->unit_type = $data["unit_type"];
        $this->view_type = implode(',', $data["view_type"]);
        $this->category_ids = $data["category_ids"];
        $this->title_ar = $data["title_ar"];
        $this->title_en = $data["title_en"];

        $this->slug_ar = Str::slug($data["title_ar"]);
        $this->slug_en = Str::slug($data["title_en"]);

        return true;
    }
}
