<?php

namespace App\Enum;

enum RefundTypes: string
{
    case FULLY = 'fully_refund';
    case HALF = 'half_refund';
}
