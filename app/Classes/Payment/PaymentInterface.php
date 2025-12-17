<?php

namespace App\Classes\Payment;

use App\Classes\Payment\DTOs\GetTransactionDetailDTO;
use App\Classes\Payment\DTOs\HandleCallbackDTO;
use App\Classes\Payment\DTOs\InitialTokenDTO;
use App\Classes\Payment\DTOs\RefundDTO;
use App\Classes\Payment\Responses\InitialTokenResponse;
use App\Classes\Payment\Responses\PaymentResponseInterface;
use App\Classes\Payment\Responses\RefundResponse;
use App\Classes\Payment\Responses\TransactionDetailResponse;

interface PaymentInterface
{
    public function refund(RefundDto $refundDto) : RefundResponse;

    public function initialToken(InitialTokenDTO $initialTokenDTO)  : InitialTokenResponse;

    public function getTransactionDetail(GetTransactionDetailDTO $detailDTO)  : TransactionDetailResponse;

    public function handleCallback(HandleCallbackDTO $callbackDTO) : PaymentResponseInterface;
}
