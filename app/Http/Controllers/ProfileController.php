<?php

namespace App\Http\Controllers;

use App\DTOs\User\Profile\UpdateProfileDTO;
use App\Http\Requests\PhoneUpdateRequest;
use App\Http\Requests\EmailUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Services\Response\WebSuccessResponse;
use App\Services\User\UpdateProfileService;
use App\Services\Booking\GetBookingHistoryService;
use App\Filters\BookingFilters;
use App\DTOs\User\Booking\GetBookingHistoryDto;
use App\Http\Resources\Website\Bookings\GetBookingCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Booking;
use App\Http\Resources\Website\Bookings\GetBookingResource;
use App\Services\Booking\CancelBookingService;
use App\DTOs\User\Booking\CancelBookingDto;
use App\Http\Requests\Api\User\Booking\CancelBookingRequest;
use App\Enum\UserVerificationActions;
use App\DTOs\User\Auth\CreateVerificationDTO;
use App\Services\User\CreateVerificationService;
use App\Enum\UserVerificationTypes;
use Symfony\Component\HttpFoundation\Response;

class ProfileController extends BaseController
{
    protected string $viewPath = 'pages.profile';

    public function __construct(
        protected UpdateProfileService $updateProfileService,
        protected GetBookingHistoryService $getBookingHistoryService,
        protected CancelBookingService $cancelBookingService,
        private CreateVerificationService $createVerificationService,
    ) {}

    /**
     * Display a listing of the resource.
     *
     * @return View
     */
    public function index(): View
    {
        $user = authUser();

        return $this->view($this->viewPath, [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): JsonResponse
    {
        $request->user()->fill($request->validated());

        $dto = new UpdateProfileDTO($request->all());

        $user = authUser();

        $this->updateProfileService->setDTO($dto)->setId($user->id)->execute();
        $user = $this->updateProfileService->getUser();

        return (new WebSuccessResponse(
            message: __('Data has been updated successfully.'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
    }

    // update phone
    public function updatePhone(PhoneUpdateRequest $request): JsonResponse
    {
        $checkPassed = validateGoogleRecaptcha($request->get('g-recaptcha-response'),'phone_update');

        if(!$checkPassed){
            return (new WebSuccessResponse(
                message: __('something went wrong ... please try again'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        $request->merge(['country_code' => str_replace('+', '', $request->get('country_code_number'))]);
        $user = auth('api')->user();

        $user->update([
            'temp_phone' => $request->get('phone_number'),
            'temp_phone_code' => $request->get('country_code')
        ]);
        $data = [
            'user_id' => $user->id,
            'type' => UserVerificationTypes::PHONE->value,
            'action' => UserVerificationActions::UPDATE_PHONE->value
        ];

        $dto = new CreateVerificationDTO($data);

        $this->createVerificationService->setDTO($dto)->execute();
        $token = $this->createVerificationService->getToken();
        $otp =  $this->createVerificationService->getOTP();

        return (new WebSuccessResponse(
            message: __('successfully'),
            hasRedirect: false,
            url: null,
            data: [
                'token' => $token,
                'otp' => $otp,
                'phone' => $request->get('phone_number'),
                'country_code' => $request->get('country_code'),
            ],
        ))->toResponse();
    }

    public function updateEmail(EmailUpdateRequest $request): JsonResponse
    {
        $checkPassed = validateGoogleRecaptcha($request->get('g-recaptcha-response'),'email_update');

        if(!$checkPassed){
            return (new WebSuccessResponse(
                message: __('something went wrong ... please try again'),
                hasRedirect: false,
                url: null,
                status: Response::HTTP_BAD_REQUEST,
            ))->toResponse();
        }

        $user = auth('api')->user();

        $user->update([
            'temp_email_code' => $request->get('updateEmail'),
        ]);

        $data = [
            'user_id' => $user->id,
            'type' => UserVerificationTypes::EMAIL->value,
            'action' => UserVerificationActions::UPDATE_EMAIL->value
        ];

        $dto = new CreateVerificationDTO($data);

        $this->createVerificationService->setDTO($dto)->execute();
        $token = $this->createVerificationService->getToken();
        $otp =  $this->createVerificationService->getOTP();

        return (new WebSuccessResponse(
            message: __('successfully'),
            hasRedirect: false,
            url: null,
            data: [
                'token' => $token,
                'otp' => $otp,
                'email' => $request->get('updateEmail'),
            ],
        ))->toResponse();
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function favorite(Request $request): JsonResponse
    {
        $user = authUser();

        $user->favorite($request->input('experience_id'));

        return response()->json(['message' => 'Experience has been added to favorites.']);
    }

    public function bookingsIndex(Request $request) 
    {
        $request->merge(['paginated' => true]);

        $dto = new GetBookingHistoryDto($request->all());
        $filters = new BookingFilters(request());

        $bookings = $this->getBookingHistoryService->setDto($dto)->setFilters($filters)->execute();

        $bookingsCollection = new GetBookingCollection($bookings, true);

        $bookingsArray = collectionToArray($bookingsCollection);

        $data = $bookingsArray['data'] ?? [];

        return view('pages.bookings.index',[
            'bookings' => $data['bookings'] ?? [],
            'pagination'  => $data['pagination'] ?? [],
            'paginationRoute' => 'bookings',
        ]);
    }

    public function bookingDetails($id)
    {
        $booking = Booking::findOrFail($id);
        $bookingResource = new GetBookingResource($booking);
        $bookingArray = collectionToArray($bookingResource);
        $data = $bookingArray['data'] ?? [];

        return view('pages.bookings.show',[
            'booking' => $data,
        ]);
    }

    public function cancelBooking(CancelBookingRequest $cancelBookingRequest, $bookingId)
    {
        $dto = new CancelBookingDto(array_merge(["booking_id" => $bookingId], $cancelBookingRequest->all()));
        $this->cancelBookingService->execute($dto);
            
        return (new WebSuccessResponse(
            message: __('Booking has been cancelled successfully.'),
            hasRedirect: true,
            url: null,
        ))->toResponse();
    }
}
