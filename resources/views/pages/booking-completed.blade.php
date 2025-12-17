<x-layout.app-layout>
    @section('page-title', __('Booking') .' | '. __('Profile'))
    @section('meta-data')
    <meta name="description" content="Booking Profile Page">
    @endsection

    <div class="bg-gray-50 min-h-screen md:px-5 xl:px-32 2xl:px-62">
        <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-sm p-6 md:p-8 mt-32 mb-8">
            @if($booking->user->type == App\Enum\UserType::COMPANY->value)
                <div class="animate-bounce-slow">
                    <img class="img-fluid mx-auto w-48" src="{{ asset('images/Group 313.svg') }}" alt="Success">
                </div>
                <div class="flex items-center gap-4 mb-8 ">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center flex-1">
                        {{ __('Booking Completed') }}
                    </h1>
                </div>
                <div class="text-center mt-8">
                    <a href="{{\LaravelLocalization::localizeURL('/')}}" 
                    class="inline-block px-8 py-4 bg-primary text-white rounded-lg transition duration-300 ease-in-out transform hover:scale-105 hover:bg-primary-dark hover:shadow-lg">
                        {{ __("Back To Home Page") }}
                    </a>
                </div>
            @else
            <div class="flex items-center gap-4 mb-8 ">
                <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center flex-1">
                    {{ __('booking pending payment') }}
                </h1>
            </div>

            <div class="flex flex-col items-center">
                <div class="w-full max-w-2xl">
                    <ul class="space-y-6">
                        @foreach(['If the host rejects or cancels your booking, you will receive a full refund.',
                                'If you cancel your booking more than 48 hours before the experience date, you will receive a full refund. If you cancel 48 hours or less you will recive 50% refund.',
                                'If payment is not completed within 15 minutes, your booking will be automatically cancelled.'] as $text)
                            <li class="flex items-start space-x-3">
                                <span class="flex-shrink-0 w-5 h-5 mt-1">
                                    <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </span>
                                <span class="text-gray-600">{{ __($text) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-12 w-full max-w-md">
                    <a href="{{ route('payment.page', ['id' => $booking->id]) }}" 
                       class="w-full inline-block px-8 py-4 bg-primary text-white text-center rounded-xl transition duration-300 ease-in-out transform hover:scale-105 hover:bg-primary-dark hover:shadow-lg">
                        {{ __('Proceed to Payment') }}
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-layout.app-layout>