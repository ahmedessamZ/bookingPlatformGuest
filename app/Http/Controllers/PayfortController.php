<?php

namespace App\Http\Controllers;

use App\Enum\UserType;
use App\Models\Admin;
use App\Enum\BookingStatus;
use App\Models\Booking;
use App\Notifications\Booking\AdminAllBookingNotification;
use App\Notifications\Booking\BookingPaymentNotification;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayfortController
{
    public $gatewayHost = 'https://checkout.payfort.com/';
    public $gatewaySandboxHost = 'https://sbcheckout.payfort.com/';
    public $language = 'en';
    public $merchantIdentifier;
    public $accessCode;
    public $SHARequestPhrase;
    public $SHAResponsePhrase;
    public $SHAType = 'sha256';
    public $command = 'PURCHASE';
    public $currency = 'SAR';
    public $sandboxMode;

    public function __construct()
    {
        $this->merchantIdentifier = env('PAYFORT_MERCHANT_IDENTIFIER');
        $this->accessCode = env('PAYFORT_ACCESS_CODE');
        $this->SHARequestPhrase = env('PAYFORT_SHA_REQUEST_PHRASE');
        $this->SHAResponsePhrase = env('PAYFORT_SHA_RESPONSE_PHRASE');
        $this->sandboxMode = env('PAYFORT_USE_SANDBOX');
    }

    public function getPaymentPage($bookingId)
    {
        $booking = Booking::wherein('status',[BookingStatus::ACCEPTED,BookingStatus::NEW])
            ->where('id', $bookingId)
            ->firstOrFail();
            
        $user = auth()->guard('api')->user();

        $merchantPageData = $this->getMerchantPageData([
            'amount' => (float) $booking->total_price,
            'bookingRef' => $booking->booking_ref,
            'customerEmail' => ($user && $user->email) ? $user->email : "info@Booking.com",
            'userId' => $user ? $user->id : auth()->guard('admin')->user()->id,
            'created_by_admin' => $booking->created_by_admin ? 1 : 0
        ]);
        
        return view('pages.payment.redirect', [
            'gatewayUrl' => $merchantPageData['url'],
            'postData' => $merchantPageData['params']
        ]);
    }

    public function getPaymentLink($booking)
    {
        // Handle both Booking model and booking ID (UUID)
        if (!$booking instanceof Booking) {
            $booking = Booking::where('status', BookingStatus::NEW)
                ->where('id', $booking)
                ->firstOrFail();
        }
        
        $paymentLink = route('payment.redirect', [
            'booking_ref' => $booking->booking_ref,
            'signature' => $this->generateLinkSignature($booking->booking_ref)
        ]);
        
        return $paymentLink;
    }

    public function getMerchantPageData($data)
    {
        $returnUrl = route('merchantPageReturn', [
            'r' => 'processMerchantPageResponse', 
            'booking_id' => $data['bookingRef'],
            'uuid' => $data['userId']
        ]);

        // Create unique merchant reference to avoid "Order already processed" error
        // Format: BOOKING_REF-TIMESTAMP or BOOKING_REF-ATTEMPT_NUMBER
        $uniqueMerchantRef = $data['created_by_admin'] == 1 ? $data['bookingRef'] . '-' . time() : $data['bookingRef'];
        
        $params = [
            'access_code' => $this->accessCode,
            'merchant_reference' => $uniqueMerchantRef,
            'return_url' => $returnUrl,
            'amount' => $this->convertFortAmount($data['amount'], $this->currency),
            'currency' => strtoupper($this->currency),
            'merchant_identifier' => $this->merchantIdentifier,
            'customer_email' => $data['customerEmail'],
            'customer_ip' => $_SERVER['REMOTE_ADDR'],
            'command' => $this->command,
            'language' => $this->language,
        ];

        $params['signature'] = $this->calculateSignature($params, 'request');
        
        $gatewayUrl = $this->sandboxMode ? 
            $this->gatewaySandboxHost . 'FortAPI/paymentPage' : 
            $this->gatewayHost . 'FortAPI/paymentPage';

        return ['url' => $gatewayUrl, 'params' => $params];
    }

    /**
     * Handle payment redirect
     * Always generates a fresh payment link for security and reliability
     */
    public function handlePaymentRedirect($bookingRef, $signature)
    {
        try {
            if (!$this->verifyLinkSignature($bookingRef, $signature)) {
                abort(403, 'Invalid payment link');
            }

            $booking = Booking::where('booking_ref', $bookingRef)
                ->whereIn('status', [BookingStatus::NEW])
                ->firstOrFail();

            if ($booking->status === BookingStatus::PAID) {
                Log::info("Booking already paid, redirecting to success page", [
                    'booking_ref' => $bookingRef
                ]);
                return redirect()->route('payment.success');
            }

            $user = $booking->user;

            $merchantPageData = $this->getMerchantPageData([
                'amount' => (float) $booking->total_price,
                'bookingRef' => $booking->booking_ref,
                'customerEmail' => $user->email ?? "info@Booking.com",
                'userId' => $user->id ?? 1,
                'created_by_admin' => $booking->created_by_admin ? 1 : 0
            ]);



            return view('pages.payment.redirect', [
                'gatewayUrl' => $merchantPageData['url'],
                'postData' => $merchantPageData['params']
            ]);
            
        } catch (ModelNotFoundException $e) {
            Log::error("Booking not found or not eligible for payment", [
                'booking_ref' => $bookingRef
            ]);
            return redirect()->route('payment.error')->with('message', 'Booking not found or already processed');
            
        } catch (Exception $e) {
            Log::error('Payment redirect error: ' . $e->getMessage(), [
                'booking_ref' => $bookingRef,
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->route('payment.error');
        }
    }

    /**
     * Generate a secure signature for the payment link
     */
    private function generateLinkSignature($bookingRef)
    {
        return hash('sha256', $bookingRef . env('APP_KEY'));
    }

    /**
     * Verify the payment link signature
     */
    private function verifyLinkSignature($bookingRef, $signature)
    {
        return hash_equals($this->generateLinkSignature($bookingRef), $signature);
    }

    private function calculateSignature($arrData, $signType = 'request')
    {
        $shaString = '';
        ksort($arrData);
        foreach ($arrData as $k => $v) {
            $shaString .= "$k=$v";
        }

        $shaString = ($signType == 'request') ?
            $this->SHARequestPhrase . $shaString . $this->SHARequestPhrase :
            $this->SHAResponsePhrase . $shaString . $this->SHAResponsePhrase;

        return hash($this->SHAType, $shaString);
    }

    private function convertFortAmount($amount, $currencyCode)
    {
        $decimalPoints = $this->getCurrencyDecimalPoints($currencyCode);
        return round($amount, $decimalPoints) * (pow(10, $decimalPoints));
    }

    private function getCurrencyDecimalPoints($currency)
    {
        $arrCurrencies = [
            'JOD' => 3, 'KWD' => 3, 'OMR' => 3, 'TND' => 3,
            'BHD' => 3, 'LYD' => 3, 'IQD' => 3
        ];
        return $arrCurrencies[$currency] ?? 2;
    }

    public function sendPaymentNotifications($booking)
    {
        try {
            $admin = Admin::where("email", env('NOTIFICATION_ADMIN'))->first();
            
            if ($admin) {
                $admin->notify(new AdminAllBookingNotification($booking, 'paid_booking'));
            }
            
            $booking->user->notify(new BookingPaymentNotification($booking, 'guest'));
            $booking->experience->user->notify(new BookingPaymentNotification($booking, 'host'));
        
        } catch (Exception $e) {
            Log::error('Error sending payment notifications: ' . $e->getMessage());
        }
    }

    public function getMerchantPageReturn()
    {
        try {
            $params = request()->query();
            $bookingRef = $params['booking_id'];
            $booking = Booking::where('booking_ref', $bookingRef)->firstOrFail();
            if ($booking->status === BookingStatus::PAID->value) {
                $this->sendPaymentNotifications($booking);
                return Redirect()->route('payment.success');
            }
            
            return Redirect()->route('payment.error');
            
        } catch (Exception $e) {
            Log::error('Merchant page return error: ' . $e->getMessage());
        }
    }
}