<?php
// This trait, DatabaseLogHelper, provides a method to log payment transactions to a database.
// The addLog method takes a Data Transfer Object (DTO) and a payment response interface,
// and based on the type of DTO (InitialTokenDTO or RefundDTO), it constructs a log record
// with relevant transaction details. If the DTO does not match any known type, it logs an error.
// Finally, if a record is created, it is saved to the TransactionLog model.

namespace App\Classes\Payment;

use App\Classes\Payment\DTOs\GetTransactionDetailDTO;
use App\Classes\Payment\DTOs\HandleCallbackDTO;
use App\Classes\Payment\DTOs\InitialTokenDTO;
use App\Classes\Payment\DTOs\RefundDTO;
use App\Classes\Payment\Responses\HandleCallbackResponse;
use App\Classes\Payment\Responses\PayloadNotVaildResponse;
use App\Classes\Payment\Responses\PaymentResponseInterface;
use App\Models\TransactionLog;
use App\DTOs\Common\DtoInterface;
use Illuminate\Support\Facades\Log;

trait DatabaseLogHelper
{
    /**
     * Adds a log entry for a payment transaction.
     *
     * @param DtoInterface $dto The Data Transfer Object containing transaction details.
     * @param PaymentResponseInterface $paymentResponse The response from the payment process.
     */
    private function addLog(DtoInterface $dto, PaymentResponseInterface $paymentResponse)
    {
        try {
            // Initialize an empty record array to hold log details
            $record = [];

            // Determine the type of DTO and construct the log record accordingly
            switch (true) {
                case $dto instanceof InitialTokenDTO:
                    $record = [
                        "merchant_reference"    => $dto->getMerchantReferenceId(),
                        "transaction_id"        => null,
                        "booking_id"            => $dto->getBookingId(),
                        "type"                  => "SDK_TOKEN",
                        "status"                => $paymentResponse->isSuccess(),
                        "request_payload"       => $dto->toArray(),
                        "response_payload"      => $paymentResponse->toArray(),
                        "message"               => $paymentResponse->getMessage()
                    ];
                    Log::info("[DatabaseLogHelper] Initial Token log created", $record);
                    break;

                case $dto instanceof RefundDTO:
                    $record = [
                        "merchant_reference"    => $dto->getMerchantReferenceId(),
                        "transaction_id"        => $dto->getTransactionId(),
                        "booking_id"            => $dto->getBookingId(),
                        "type"                  => "REFUND",
                        "status"                => $paymentResponse->isSuccess(),
                        "request_payload"       => $dto->toArray(),
                        "response_payload"      => $paymentResponse->toArray(),
                        "message"               => $paymentResponse->getMessage()
                    ];
                    Log::info("[DatabaseLogHelper] Refund log created", $record);
                    break;

                case $dto instanceof GetTransactionDetailDTO:
                    $record = [
                        "merchant_reference"    => $dto->getTransactionId(),
                        "transaction_id"        => $paymentResponse->getTransactionId(),
                        "booking_id"            => $dto->getBookingId(),
                        "type"                  => "CHECK_STATUS",
                        "status"                => $paymentResponse->isSuccess(),
                        "request_payload"       => $dto->toArray(),
                        "response_payload"      => $paymentResponse->toArray(),
                        "message"               => $paymentResponse->getMessage()
                    ];
                    Log::info("[DatabaseLogHelper] Transaction Detail log created", $record);
                    break;

                case $dto instanceof HandleCallbackDTO and $paymentResponse instanceof PayloadNotVaildResponse:
                    $record = [
                        "merchant_reference"    => $dto->getMerchantReferenceId(),
                        "transaction_id"        => $paymentResponse->getTransactionId(),
                        "booking_id"            => $dto->getBookingId(),
                        "type"                  => "PAYLOAD_NOT_VALID",
                        "status"                => $paymentResponse->isSuccess(),
                        "request_payload"       => $dto->toArray(),
                        "response_payload"      => $paymentResponse->toArray(),
                        "message"               => $paymentResponse->getMessage()
                    ];
                    Log::info("[DatabaseLogHelper] Transaction Payload not valid log created", $record);
                    break;

                case $dto instanceof HandleCallbackDTO and $paymentResponse instanceof HandleCallbackResponse:
                    $record = [
                        "merchant_reference"    => $dto->getMerchantReferenceId(),
                        "transaction_id"        => $paymentResponse->getTransactionId(),
                        "booking_id"            => $dto->getBookingId(),
                        "type"                  => "DECLINED",
                        "status"                => $paymentResponse->isSuccess(),
                        "request_payload"       => $dto->toArray(),
                        "response_payload"      => $paymentResponse->toArray(),
                        "message"               => $paymentResponse->getMessage()
                    ];
                    Log::info("[DatabaseLogHelper] Transaction handle callback log created", $record);
                    break;

                default:
                    // Log an error if the DTO type is not recognized
                    Log::error("[DatabaseLogHelper] Unrecognized DTO type for logging.");
                    break;
            }

            // If a record was created, save it to the TransactionLog model
            if (!empty($record)) {
                TransactionLog::create($record);
            }
        } catch (\Exception $exception) {
            Log::error("[DatabaseLogHelper] Failed to add log: " . $exception->getMessage());
        }
    }
}
