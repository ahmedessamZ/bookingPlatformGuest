<?php

namespace App\Enum;


enum FaqTypes : string
{

    case PRIVACY = "Privacy";
    case TERM = "Term";
    case FAQ = "Faq";
    case WORK = "Work";
    case HOST = "Host";

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PRIVACY =>'Privacy' ,
            self::FAQ =>'Faq' ,
            self::WORK=> 'Work' ,
            self::HOST => 'Host' ,
            self::TERM => 'Term' ,
        };
    }

}
