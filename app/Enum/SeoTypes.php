<?php


namespace App\Enum;


enum SeoTypes: int implements HasLabel{
    case HOME = 1;
    case FAQ = 2;
    case ABOUTUS = 3;
    case POLICY = 4;
    case TERMS = 5;
    case HOWITWORKS = 6;
    case HOWTOBECOMEHOST = 7;
    case LOGIN = 8;
    case REGISTER = 9;
    case CONTACT = 10;
    case EXPERIENCE = 11;
    case REFUND_POLICY = 12;
    case B2B = 13;
    case PAYMENT = 101;

    public function getLabel(): ?string
    {
        return match ($this) {
            self::HOME =>'Home' ,
            self::FAQ =>'FAQ' ,
            self::ABOUTUS => 'About us' ,
            self::B2B => 'B2b',
            self::POLICY=> 'Policy' ,
            self::TERMS => 'Terms' ,
            self::HOWITWORKS => 'How it works',
            self::HOWTOBECOMEHOST => 'How to become a host' ,
            self::LOGIN => 'Login' ,
            self::REGISTER => 'Register' ,
            self::CONTACT => 'Contact us' ,
            self::EXPERIENCE => 'Experience',
            self::PAYMENT => 'payment',
            self::REFUND_POLICY => 'Refund Policy',
        };
    }

}
