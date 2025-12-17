<?php

namespace App\DTOs\User\Booking;

use App\DTOs\Common\AbstractDTO;

class CallBackPaymentDto extends AbstractDTO
{
    private $transactionId;
    private $merchantReference;
    private $amount;
    private $signature;
    private $status;
    private $data;
    private $command;
    private $message;

    /**
     * Convert DTO to array representation
     *
     * @return array
     */
    final public function toArray(): array
    {
        return [
            "transaction_id"     => $this->transactionId,
            "merchant_reference" => $this->merchantReference,
            "amount"             => $this->amount,
            "signature"          => $this->signature,
            "status"             => $this->status,
            "data"               => $this->data,
            "command"            => $this->command,
            "message"            => $this->message,
        ];
    }

    /**
     * Map input data to DTO properties
     *
     * @param array $data
     * @return bool
     */
    final protected function map(array $data): bool
    {
        $this->transactionId = $data["fort_id"];
        $this->merchantReference = $data["merchant_reference"];
        $this->amount = $data["amount"];
        $this->status = $data["status"];
        $this->data = $data;
        $this->command = $data["command"];
        $this->message = $data["response_message"];
        $this->signature = $data["signature"];
        return true;
    }

    public function getTransactionId()
    {
        return $this->transactionId;
    }

    public function getMerchantReferenceId()
    {
        return $this->merchantReference;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getSignature()
    {
        return $this->signature;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getData()
    {
        return $this->data;
    }

    public function getMessage()
    {
        return $this->message;
    }

    public function transactionIsRefunded()
    {
        return $this->command == "REFUND";
    }
}
