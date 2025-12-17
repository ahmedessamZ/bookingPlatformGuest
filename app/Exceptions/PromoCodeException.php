<?php

namespace App\Exceptions;

use Exception;

class PromoCodeException extends Exception
{
    protected $errorCode;

    public function __construct($message, $code = 0)
    {
        $this->errorCode = $code;
        parent::__construct($message, $code);
    }

    public function getErrorCode()
    {
        return $this->errorCode;
    }
}
