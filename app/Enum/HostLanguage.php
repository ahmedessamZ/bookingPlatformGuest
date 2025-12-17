<?php

namespace App\Enum;

enum HostLanguage: int implements HasLabel
{
    case NON_SPEAKER = 1;
    case LOW = 2;
    case MEDIUM = 3;
    case PROFICIENT = 4;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::NON_SPEAKER => __('Non-Speaker'),
            self::LOW => __('Low'),
            self::MEDIUM => __('Medium'),
            self::PROFICIENT => __('Proficient'),
        };
    }

    public static function  getHostLanguageLevel($level){
        $languageLevel = "";
        if($level ==  self::NON_SPEAKER->value){
            $languageLevel = __('Non-Speaker') ;
        }
        if($level ==  self::LOW->value){
            $languageLevel = __('Low') ;
        }
        if($level ==  self::MEDIUM->value){
            $languageLevel = __('Medium') ;
        }
        if($level ==  self::PROFICIENT->value){
            $languageLevel = __('Proficient') ;
        }
        return $languageLevel;
    }

    public static function values(): array
    {
        return [
            self::NON_SPEAKER,
            self::LOW,
            self::MEDIUM,
            self::PROFICIENT
        ];
    }
}
