<?php

namespace App\Enum;


enum PromoCodeTypes:int implements HasLabel
{
    case ONE_TIME = 1;
    case MORE_THAN_ONE_TIME = 2;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ONE_TIME =>'One Time' ,
            self::MORE_THAN_ONE_TIME =>'More Than One Time' ,
        };
    }
}

