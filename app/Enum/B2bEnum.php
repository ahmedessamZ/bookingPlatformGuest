<?php
namespace App\Enum;

enum B2bEnum: int implements HasLabel
{
    case VENUES = 1;
    case EXPERIENCE = 2;
    case CUSTOMIZED = 3;
    
    public function getLabel(): ?string
    {

        return match ($this) {
            self::VENUES => 'Venues',
            self::EXPERIENCE => 'Experiences',
            self::CUSTOMIZED => 'Customized Trips',
        };
    }

    public static function getLabels(): array
    {
        return array_map(fn($case) => $case->getLabel(), self::cases());
    }
}
