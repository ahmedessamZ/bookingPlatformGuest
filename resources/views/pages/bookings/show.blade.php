<x-layout.app-layout>
    <div class="bg-gradient-to-br from-BackgroundType to-background min-h-screen">
        @section('page-title', __('Inner Booking Details Page'))

        @section('meta-data')
        <meta name="description" content="Booking Inner Booking Details Page">
        @endsection

        <div class="md:px-5 xl:px-32 2xl:px-62">
            <!-- COMPLETELY NEW HEADER -->
            <div class="relative mb-12 mt-32 overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-reviews to-primary p-8 shadow-2xl">
                <div class="absolute inset-0 opacity-20" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
                <div class="relative z-10 flex items-center gap-6">
                    <button onclick="window.history.back()" class="w-14 h-14 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300 hover:scale-110">
                        <i class="fas fa-arrow-left text-white text-xl"></i>
                    </button>
                    <div>
                        <h1 class="text-4xl lg:text-5xl font-black text-white mb-2">
                            {{ __('Booking Details') }}
                        </h1>
                        <p class="text-white/80 text-lg">{{ __('View and manage your booking information') }}</p>
                    </div>
                </div>
            </div>

            <!-- Content area -->
            <div class="col-span-12 md:col-span-9 p-4">
                @if (session('success'))
                    <div x-data="" 
                         x-init="setTimeout(() => $el.remove(), 3000)"
                         class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Left Column -->
                    <div class="w-full space-y-6">
                        <!-- MASSIVE Experience Info Card -->
                        <div class="bg-white rounded-3xl shadow-hover border-2 border-primary/20 overflow-hidden">
                            <div class="relative h-48">
                                <img src="{{ $booking['image']['path_thumbnail'] ?? asset('images/placeholder.png') }}" alt="Experience" class="w-full h-full object-cover" />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute bottom-4 left-4 right-4">
                                    <h2 class="text-2xl font-black text-white mb-2">
                                        {{ $booking['title'] }}
                                    </h2>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="px-3 py-1 bg-primary/90 backdrop-blur-sm rounded-full text-xs font-bold text-white">
                                            {{ __(App\Enum\BookingType::getTypeText($booking['type'])) }}
                                        </span>
                                        @if($booking['switch_special_booking'])
                                            <span class="px-3 py-1 bg-reviews/90 backdrop-blur-sm rounded-full text-xs font-bold text-white">
                                                <i class="fas fa-star me-1"></i>{{ __('Special Booking') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-map-marker-alt text-reviews text-lg"></i>
                                        <span class="text-base font-bold text-black">{{ $booking['experience_city'] }}</span>
                                    </div>
                                    @if ($booking['experience_rate'] != 0.0)
                                    <div class="flex items-center gap-2 px-3 py-1.5 bg-yellow/10 rounded-full">
                                        <i class="fas fa-star text-yellow"></i>
                                        <span class="text-base font-bold text-black">{{ $booking['experience_rate'] }}</span>
                                    </div>
                                    @endif
                                </div>
                                <div class="flex items-baseline gap-2">
                                    @if($booking['type'] == 1)
                                        <span class="text-3xl font-black text-primary">{{ currencyConvert($booking['experience_price']) }}</span>
                                        <span class="text-base text-customgray">/ {{$booking['price_unit'] }}</span>
                                    @else
                                        <span class="text-3xl font-black text-primary">{{ currencyConvert($booking['stay_price']) }}</span>
                                        <span class="text-base text-customgray">/ {{$booking['price_unit'] }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- MASSIVE Status Card -->
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-info-circle text-white"></i>
                                </div>
                                {{ __('Status') }}
                            </h3>
                            <div
                                @class([
                                    'flex items-center justify-between w-full gap-3 px-6 py-5 rounded-2xl border-2 shadow-lg',
                                    'bg-yellow/10 border-yellow' => in_array($booking['status'], [App\Enum\BookingStatus::PENDING->value, App\Enum\BookingStatus::NEW->value]),
                                    'bg-green-50 border-green-500' => in_array($booking['status'], [App\Enum\BookingStatus::ACCEPTED->value, App\Enum\BookingStatus::PAID->value, App\Enum\BookingStatus::COMPLETED->value]),
                                    'bg-red-50 border-red-500' => $booking['status'] === App\Enum\BookingStatus::REJECTED->value,
                                    'bg-gray-50 border-gray-500' => $booking['status'] === App\Enum\BookingStatus::CANCEL->value,
                                ])>
                                <div class="flex items-center gap-3">
                                    <div @class([
                                        'w-10 h-10 rounded-xl flex items-center justify-center shadow-lg',
                                        'bg-yellow' => in_array($booking['status'], [App\Enum\BookingStatus::PENDING->value, App\Enum\BookingStatus::NEW->value]),
                                        'bg-green-500' => in_array($booking['status'], [App\Enum\BookingStatus::ACCEPTED->value, App\Enum\BookingStatus::PAID->value, App\Enum\BookingStatus::COMPLETED->value]),
                                        'bg-red-500' => $booking['status'] === App\Enum\BookingStatus::REJECTED->value,
                                        'bg-gray-500' => $booking['status'] === App\Enum\BookingStatus::CANCEL->value,
                                    ])>
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span @class([
                                        'text-lg font-black',
                                        'text-yellow' => in_array($booking['status'], [App\Enum\BookingStatus::PENDING->value, App\Enum\BookingStatus::NEW->value]),
                                        'text-green-500' => in_array($booking['status'], [App\Enum\BookingStatus::ACCEPTED->value, App\Enum\BookingStatus::PAID->value, App\Enum\BookingStatus::COMPLETED->value]),
                                        'text-red-500' => $booking['status'] === App\Enum\BookingStatus::REJECTED->value,
                                        'text-gray-500' => $booking['status'] === App\Enum\BookingStatus::CANCEL->value,
                                    ])>
                                        {{ __($booking['status']) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- MASSIVE Dates Card -->
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-calendar-alt text-white"></i>
                                </div>
                                {{ __('Dates') }}
                            </h3>
                            <div class="flex items-center gap-3 px-5 py-4 bg-BackgroundType rounded-2xl border-2 border-bordercard hover:border-primary transition-all duration-300">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fas fa-calendar text-primary"></i>
                                </div>
                                <span class="text-base font-bold text-black">{{$booking['date'] }}</span>
                            </div>
                        </div>

                        @if($booking['booked_time_slot'])
                        <!-- MASSIVE Time Slot Card -->
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-clock text-white"></i>
                                </div>
                                {{ __('booked_time_slot') }}
                            </h3>
                            <div class="flex items-center gap-3 px-5 py-4 bg-BackgroundType rounded-2xl border-2 border-bordercard hover:border-primary transition-all duration-300">
                                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-sm">
                                    <i class="fas fa-clock text-primary"></i>
                                </div>
                                <span class="text-base font-bold text-black">{{ $booking['booked_time_slot'] }}</span>
                            </div>
                        </div>
                        @endif

                        <!-- MASSIVE Extra Services Card -->
                        @isset($booking['booked_aminties'][0])
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-plus-circle text-white"></i>
                                </div>
                                {{ __('Extra Experience/Service') }}
                            </h3>
                            <div class="space-y-3">
                                @foreach ($booking['booked_aminties'] as $ameinty)
                                <div class="flex items-center gap-3 px-5 py-4 bg-BackgroundType rounded-2xl border-2 border-bordercard">
                                    <div class="w-2 h-2 bg-primary rounded-full"></div>
                                    <span class="text-base font-medium text-black">
                                        {{ __(':name * :quantity = :total', [
                                            'name' => $ameinty['name']. ' ('. currencyConvert($ameinty['price_after']) .')',
                                            'quantity' => $ameinty['booked_quantity'],
                                            'total' => currencyConvert($ameinty['booked_quantity'] * $ameinty['price_after'])
                                        ]) }}
                                    </span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endisset

                        @if($booking['switch_special_booking'] == 1)
                        <!-- MASSIVE Special Booking Card -->
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-star text-white"></i>
                                </div>
                                {{ __('Special Booking arrival time') }}
                            </h3>
                            <div class="flex items-center gap-3 px-5 py-4 bg-BackgroundType rounded-2xl border-2 border-bordercard hover:border-primary transition-all duration-300">
                                <div class="w-2 h-2 bg-primary rounded-full"></div>
                                <span class="text-base font-bold text-black">{{ $booking['arrival_time'] }}</span>
                            </div>
                        </div>
                        @endif
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        <!-- MASSIVE About Host Card -->
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-user-circle text-white"></i>
                                </div>
                                {{__('About Host')}}
                            </h3>
                            <div class="flex items-center gap-4 px-5 py-4 bg-BackgroundType rounded-2xl border-2 border-bordercard hover:border-primary transition-all duration-300">
                                <div class="relative">
                                    <img src="{{ asset('images/person.webp') }}" alt="Host"
                                        class="w-16 h-16 rounded-full object-cover border-2 border-primary shadow-lg" />
                                    <div class="absolute bottom-0 right-0 w-5 h-5 bg-green-500 rounded-full border-2 border-white"></div>
                                </div>
                                <div>
                                    <p class="text-lg font-black text-black mb-1">{{ $booking['host_name'] }}</p>
                                    <p class="text-sm text-subtitlecolor font-medium">{{ __('Host') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- MASSIVE Notes Card -->
                        @if ($booking['notes_for_host'] != null)
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-4 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-sticky-note text-white"></i>
                                </div>
                                {{ __('Notes for host') }}
                            </h3>
                            <div class="px-5 py-4 bg-BackgroundType rounded-2xl border-2 border-bordercard">
                                <p class="text-base text-customgray leading-relaxed">
                                    {{ $booking['notes_for_host'] }}
                                </p>
                            </div>
                        </div>
                        @endif
                        <!-- MASSIVE Payment Details Card -->
                        <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                            <h3 class="text-xl font-black text-black mb-6 flex items-center gap-3">
                                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-credit-card text-white"></i>
                                </div>
                                {{ __('Payment details') }}
                            </h3>
                            <div class="space-y-6">
                                <!-- Added headers -->
                                @if ($booking['type'] == 1)
                                <div class="mb-8">
                                    <div class="flex justify-between items-center font-semibold text-black">
                                        <span>{{ __('# Persons') }}</span>
                                        <span> {{ $booking['number_of_guests'] }} </span>
                                    </div>
                                    <div class="flex justify-between items-center font-semibold text-black">
                                        <span>{{ __('Sub total') }}</span>
                                        <span>{{ currencyConvert($booking['number_of_guests'] * $booking['experience_price']) }}</span>
                                    </div>
                                </div>
                                @else
                                <div class="flex justify-between text-primary font-medium">
                                    <span>{{__('Date')}}</span>
                                    <span>{{ __('Price') }}</span>
                                </div>

                                <div class="flex justify-between font-semibold text-black mb-8">
                                    <div class="space-y-1">
                                        @foreach($booking['dates'] as $bookingDate)
                                        <p> {{ $bookingDate['date'] }}</p>
                                        @endforeach
                                    </div>
                                    <div class="space-y-1 text-right">
                                        @foreach($booking['dates'] as $bookingDate)
                                        <p>{{ currencyConvert($bookingDate['price']) }}</p>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="flex justify-between items-center font-semibold text-black">
                                    <span>{{ __('Sub total') }}</span>
                                    <span>
                                        {{ currencyConvert(array_sum(array_column($booking['dates'], 'price'))) }}
                                    </span>
                                </div>
                                @endif
                                @isset($booking['booked_aminties'][0])
                                <div class="mb-8">
                                    @foreach($booking['booked_aminties'] as $ameinty)
                                    <div class="flex justify-between items-center font-semibold text-black mb-2">
                                        <span>{{ __(':name * :quantity', [
                                            'name' => $ameinty['name'] . ' ('. currencyConvert($ameinty['price_after']) .')',
                                            'quantity' => $ameinty['booked_quantity']
                                        ]) }}</span>
                                        <span>{{ currencyConvert($ameinty['booked_quantity'] * $ameinty['price_after']) }}</span>
                                    </div>
                                    @endforeach
                                </div>
                                @endisset

                                @if($booking['discount'] != 0)
                                <div class="flex justify-between items-center px-4 py-3 bg-green-50 rounded-xl border-2 border-green-500">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-tag text-green-500"></i>
                                        <span class="font-bold text-green-600">{{ __('Promo Code') }}</span>
                                    </div>
                                    <span class="text-lg font-black text-green-600">-{{ currencyConvert($booking['discount']) }}</span>
                                </div>
                                @endif

                                <!-- MASSIVE Total -->
                                <div class="flex justify-between items-center px-6 py-5 bg-gradient-to-r from-primary/10 to-reviews/10 rounded-2xl border-2 border-primary">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                            <i class="fas fa-money-bill-wave text-white"></i>
                                        </div>
                                        <span class="text-lg font-black text-black">{{ __('Total') }}</span>
                                    </div>
                                    <span class="text-3xl font-black text-primary">{{ currencyConvert($booking['price']) }}</span>
                                </div>

                                @if($booking['can_pay'])
                                    <a href="{{ route('payment.page', ['id' => $booking['id']]) }}"
                                        class="block w-full px-8 py-5 bg-gradient-to-r from-primary via-reviews to-yellow text-white text-center text-xl font-black rounded-2xl shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300 cursor-pointer">
                                        <i class="fas fa-credit-card me-2"></i>
                                        {{__('pay')}}
                                    </a>
                                @endif

                                @if(in_array( $booking['status'],[App\Enum\BookingStatus::PENDING->value, App\Enum\BookingStatus::ACCEPTED->value, App\Enum\BookingStatus::PAID->value]))
                                    <div class="pt-6 mt-6 border-t-2 border-bordercard">
                                        <form x-data="cancelBookingFormHandler('{{ route('cancel.page', ['id' => $booking['id']]) }}')"
                                              x-on:submit.prevent="submitForm"
                                              action="{{ route('cancel.page', ['id' => $booking['id']]) }}"
                                              method="POST">
                                            @csrf
                                            <div class="mb-4">
                                                <label for="cancel_note" class="flex items-center gap-2 text-base font-bold text-black mb-3">
                                                    <i class="fas fa-comment-dots text-primary"></i>
                                                    {{ __('Cancellation Note') }}
                                                </label>
                                                <textarea id="cancel_note" name="note" rows="3"
                                                    class="w-full px-5 py-4 bg-BackgroundType border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300"
                                                    placeholder="{{ __('Please provide a reason for cancellation') }}"></textarea>
                                                <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="cancel_noteMessage"></span>
                                            </div>
                                            <button type="submit"
                                                class="block w-full px-8 py-5 bg-gray-500 hover:bg-gray-600 text-white text-center text-xl font-black rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 cursor-pointer">
                                                <span x-show="!loading">
                                                    <i class="fas fa-times-circle me-2"></i>
                                                    {{__('Cancel')}}
                                                </span>
                                                <div x-show="loading" class="animate-spin inline-block size-8 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading">
                                                    <span class="sr-only">Loading...</span>
                                                </div>
                                            </button>
                                            <div class="error-container text-red-500 text-base font-bold mt-3 text-center" x-show="errorMessage" x-text="errorMessage"></div>
                                            <div class="success-container text-center mt-3 text-green-500 text-base font-bold" x-show="successMessage" x-text="successMessage"></div>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout.app-layout>