<?php


namespace App\Enum;


enum ContactUsStatus :int implements HasLabel
{
    case UNSEEN = 0;
    case SEEN = 1;
    case REPLIED = 2;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::UNSEEN => 'unseen',
            self::REPLIED => 'replied',
            self::SEEN => 'seen',
        };
    }
}
