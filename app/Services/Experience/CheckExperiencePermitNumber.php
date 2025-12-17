<?php

namespace App\Services\Experience;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class CheckExperiencePermitNumber
{
    const USER_NAME= 'Booking_user';
    const PASSWORD= 'hIh0Mepr0dU$3r';

    const BASE_URL= 'https://prod-api.mt.gov.com/gateway/TLG/1.0/getAccommodationLicenseDetails';


    /**
     * Validate permit number with MT API
     *
     * @param string $permitNumber
     * @param string $idNumber
     * @return JsonResponse|null
     * @throws ConnectionException
     */
    public function execute(string $permitNumber, string $idNumber): ?JsonResponse
    {
        $apiPayload = [
            'permitNumber' => $permitNumber,
            'idNumber' => $idNumber,
        ];

        $apiResponse = Http::withBasicAuth(self::USER_NAME, self::PASSWORD)
            ->post(self::BASE_URL, $apiPayload);

        if (!$apiResponse->successful()) {
            throw new ConnectionException(__('unable_to_verify_permit_details'));
        }

        $apiData = $apiResponse->json();

        if (isset($apiData['errorCodes']) && $apiData['errorCodes'][0] !== "0") {
            throw new ConnectionException(__('invalid_permit_details_or_id'));
        }

        if (isset($apiData['data']['permitStatusName']) && strtolower($apiData['data']['permitStatusName']) === 'expired') {
            throw new ConnectionException(__('this_permit_is_expired'));
        }

        return null;
    }
}
