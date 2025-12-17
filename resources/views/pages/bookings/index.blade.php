<x-layout.app-layout>

    @section('page-title', __('Booking') .' | '. __('Bookings History'))

    @section('meta-data')
    <meta name="description" content="Booking Profile Page">
    @endsection

    <!-- DRAMATIC NEW BACKGROUND -->
    <div class="bg-gradient-to-br from-BackgroundType to-background min-h-screen md:px-5 xl:px-32 2xl:px-62">
        <div class="w-full rounded-lg p-4 md:p-6">

            <!-- MASSIVE GRADIENT HEADER -->
            <div class="relative mb-12 mt-32 overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-reviews to-yellow p-8 lg:p-12 shadow-2xl">
                <div class="relative z-10 flex items-center gap-6">
                    <button onclick="window.history.back()" class="w-14 h-14 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/angelright.svg') }}" alt="back icon" class="w-6 h-6 brightness-0 invert">
                    </button>
                    <h1 class="text-4xl lg:text-5xl font-black text-white">
                        {{ __('Bookings History') }}
                    </h1>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-8">

                <!-- Content Section -->
                <div class="flex-1 flex flex-col items-center text-center">
                    <!-- MASSIVE TABS - Card Style -->
                    <div class="inline-flex bg-white p-2 rounded-2xl shadow-xl gap-3 border-2 border-primary/20">
                        <a href="{{ route('profile.index') }}" class="tab-btn px-10 py-4 flex items-center justify-center bg-BackgroundType text-primary rounded-xl text-lg font-black hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-user me-2"></i>
                            {{ __('Profile') }}
                        </a>
                        <a href="{{ route('bookings.index') }}?status={{ null }}" class="tab-btn px-10 py-4 bg-gradient-to-r from-primary to-reviews text-white flex items-center justify-center rounded-xl text-lg font-black shadow-lg transition-all duration-300">
                            <i class="fas fa-history me-2"></i>
                            {{ __('Bookings History') }}
                        </a>
                    </div>

                    <!-- Profile Content -->
                    <div class="w-full mt-8">
                        <!-- Profile Content -->
                        <div data-content="profile" class="w-full mt-8">
                            <div class="grid grid-cols-12 gap-4 lg:gap-24">

                                <div class="col-span-12 lg:col-span-12 space-y-6">


                                    <!-- Sidebar -->
                                    <div class="flex flex-col md:flex-row gap-6">
                                        <!-- MASSIVE SIDEBAR -->
                                        <div id="bookingSidebar" class="w-full md:w-1/4">
                                            <div class="bg-white rounded-3xl p-6 shadow-card border-2 border-primary/20">
                                                <h3 class="text-2xl font-black text-black mb-6 pb-4 border-b-2 border-bordercard flex items-center gap-3">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                                        <i class="fas fa-filter text-white"></i>
                                                    </div>
                                                    {{ __('My Bookings') }}
                                                </h3>
                                                <div class="flex flex-col space-y-3">
                                                    <a href="?status={{ null }}"
                                                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request('status') === null ? 'bg-gradient-to-r from-primary to-reviews text-white shadow-lg' : 'bg-BackgroundType text-black hover:bg-primary/10' }}">
                                                        <div class="w-8 h-8 {{ request('status') === null ? 'bg-white/20' : 'bg-white' }} rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-layer-group {{ request('status') === null ? 'text-white' : 'text-primary' }}"></i>
                                                        </div>
                                                        <span class="font-bold">{{ __('all') }}</span>
                                                    </a>
                                                    @foreach(App\Enum\BookingStatus::cases() as $status)
                                                    <a href="?status={{ $status->value }}"
                                                        class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-300 {{ request('status') === $status->value ? 'bg-gradient-to-r from-primary to-reviews text-white shadow-lg' : 'bg-BackgroundType text-black hover:bg-primary/10' }}">
                                                        <div class="w-8 h-8 {{ request('status') === $status->value ? 'bg-white/20' : 'bg-white' }} rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-bookmark {{ request('status') === $status->value ? 'text-white' : 'text-primary' }}"></i>
                                                        </div>
                                                        <span class="font-bold">{{ __($status->value) }}</span>
                                                    </a>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>


                                        <!-- Content Section -->
                                        <div class="flex-1 flex flex-col items-center text-center">

                                            <!-- History Content -->
                                            <div data-content="history" class="w-full max-w-7xl mt-8">
                                                <div class="grid grid-cols-1 gap-6">

                                                    @if(count($bookings) > 0)
                                                        @foreach ($bookings as $booking)
                                                            <!-- MASSIVE BOOKING CARD -->
                                                            <div class="bg-white rounded-3xl border-2 border-transparent hover:border-primary p-6 shadow-card hover:shadow-hover transition-all duration-300">
                                                                <!-- Header: Date & Status -->
                                                                <div class="flex items-center justify-between mb-6 pb-4 border-b-2 border-bordercard">
                                                                    <div class="flex items-center gap-3">
                                                                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                                                            <i class="fas fa-calendar-alt text-white"></i>
                                                                        </div>
                                                                        <div>
                                                                            <span class="text-base font-bold text-black block">
                                                                                @if(app()->getLocale() == 'ar')
                                                                                    @if(strpos($booking['date'], '-') !== false)
                                                                                        {{ trim(explode('-', $booking['date'])[1]) }}
                                                                                    @else
                                                                                        {{ \Carbon\Carbon::parse($booking['date'])->locale('ar')->isoFormat('DD MMMM YYYY') }}
                                                                                    @endif
                                                                                @else
                                                                                    {{ $booking['date'] }}
                                                                                @endif
                                                                            </span>
                                                                            <span class="text-sm text-subtitlecolor">
                                                                                ({{ __(App\Enum\BookingType::getTypeText($booking['type'])) }})
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <span class="px-6 py-3 bg-gradient-to-r from-primary to-reviews text-white rounded-full text-sm font-black shadow-lg">
                                                                        {{ __($booking['status']) }}
                                                                    </span>
                                                                </div>

                                                                <!-- Content: Image & Details -->
                                                                <div class="flex gap-6 mb-6 text-left">
                                                                    <a href="{{ route('bookings.show', $booking['id']) }}" class="flex-shrink-0">
                                                                        <div class="relative overflow-hidden rounded-2xl w-32 h-32 border-2 border-primary/20 shadow-lg group">
                                                                            <img src="{{ $booking['image']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                                                                                alt="Booking Image"
                                                                                class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-110">
                                                                        </div>
                                                                    </a>
                                                                    <div class="flex flex-col justify-center flex-1">
                                                                        <a href="{{ route('bookings.show', $booking['id']) }}">
                                                                            <h3 class="text-xl lg:text-2xl font-black text-black mb-3 line-clamp-1 hover:text-primary transition-colors duration-200">
                                                                                {{ $booking['title']}}
                                                                            </h3>
                                                                        </a>
                                                                        <p class="text-base text-customgray line-clamp-2 leading-relaxed">
                                                                            {{ html_entity_decode(strip_tags($booking['description'])) }}
                                                                        </p>
                                                                    </div>
                                                                </div>

                                                                <!-- Footer: Price & Action -->
                                                                <div class="flex items-center justify-between pt-4 border-t-2 border-bordercard">
                                                                    <div class="flex items-center gap-3">
                                                                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                                                            <i class="fas fa-money-bill-wave text-white"></i>
                                                                        </div>
                                                                        <div>
                                                                            <span class="text-xs text-subtitlecolor uppercase tracking-wide block mb-1">{{ __('Total Price') }}</span>
                                                                            <span class="text-2xl font-black text-primary">
                                                                                {{ $booking['price'].' '.__('SAR') }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    @if($booking['can_pay'])
                                                                        <a href="{{ route('payment.page', ['id' => $booking['id']]) }}"
                                                                            class="px-8 py-4 bg-gradient-to-r from-primary via-reviews to-yellow text-white rounded-2xl text-lg font-black shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                                                                            <i class="fas fa-credit-card me-2"></i>
                                                                            {{__('pay')}}
                                                                        </a>
                                                                    @else
                                                                        <a href="{{ route('bookings.show', $booking['id']) }}"
                                                                            class="px-8 py-4 bg-gradient-to-r from-primary to-reviews text-white rounded-2xl text-lg font-black shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                                                                            <i class="fas fa-eye me-2"></i>
                                                                            {{__('show')}}
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="col-span-4 flex items-center justify-center min-h-[300px]">
                                                            <div class="text-center">
                                                                <div class="w-20 h-20 bg-gradient-to-br from-primary to-reviews rounded-2xl flex items-center justify-center shadow-lg mx-auto mb-4">
                                                                    <i class="fas fa-inbox text-white text-3xl"></i>
                                                                </div>
                                                                <p class="text-xl font-bold text-customgray">{{ __('No bookings found') }}</p>
                                                            </div>
                                                        </div>
                                                    @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </div>
   @if(count($bookings) > 0)
   <x-general.pagination :pagination="$pagination" :route="$paginationRoute"/>
   @endif
    </div>
</x-layout.app-layout>