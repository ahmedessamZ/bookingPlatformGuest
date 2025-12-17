<?php

namespace App\Classes\Payment\Constants;

class PaymentStatus
{
    const SDK_TOKEN_CREATION_SUCCESS = "22";
    const REFUND_SUCCESS = "06";
    const PURCHASE_SUCCESS = "14";
    const CAPTURE_SUCCESS = "04";
    const TRANSACTION_PENDING = "19";
}
