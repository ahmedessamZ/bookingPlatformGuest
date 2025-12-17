<?php


namespace App\Enum;


enum AppTypes: int implements HasLabel{
    case USER_APP = 1;
    case PROVIDER_APP = 2;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::USER_APP =>'user app' ,
            self::PROVIDER_APP =>'provider app' ,

        };
    }

}
