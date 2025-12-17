<?php

namespace App\Enum;

enum ActivationType: int
{
    case ACTIVE = 1;
    case INACTIVE = 2;
    case REJECT = 3;
    case DRAFT = 4;
}
