<?php

namespace App\Enum;

enum FeedbackQuestionsTypes: int
{
    case STARS = 1;
    case TEXT = 2;
    case CHOOSE = 3;

    public function getType(): string
    {
        return match ($this) {
            self::TEXT => 'Text',
            self::CHOOSE => 'Choose',
            default => 'Stars',
        };
    }

    public static function getTypes(): array
    {
        return [
            self::TEXT->value => 'Text',
            self::CHOOSE->value => 'Choose',
            self::STARS->value => 'Stars',
        ];
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::TEXT => 'Text',
            self::CHOOSE => 'Choose',
            default => 'Stars',
        };
    }
}
