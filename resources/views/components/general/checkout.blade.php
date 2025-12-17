<form action="{{ route('booking.store') }}" method="POST" id="checkout-form">
    @csrf
    <input type="hidden" name="experience_id" value="{{ $experience['id'] }}">
    <input type="hidden" name="type" value="{{ request()->type }}">
    <input type="hidden" name="time" value="{{ request()->arrival_time }}">
    <input type="hidden" name="selected_time_slot" value="{{ request()->selected_time_slot }}">
    <input type="hidden" name="males" id="males_input">
    <input type="hidden" name="females" id="females_input">
    <input type="hidden" name="children" id="children_input">
    <input type="hidden" name="extra_services" id="services_input">

    <!-- Gradient Hero Section -->
    <div class="relative bg-gradient-to-br from-primary via-secondary to-primary pt-32 pb-20 overflow-hidden">
        <div class="absolute inset-0 bg-[url('/images/pattern.svg')] opacity-10"></div>
        <div class="absolute top-20 right-20 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 left-10 w-72 h-72 bg-secondary/20 rounded-full blur-3xl"></div>

        <div class="relative px-5 sm:px-5 md:px-5 lg:px-56 xl:px-56">
            <!-- Header with Back Button -->
            <div class="flex items-center gap-6 mb-8" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                <button type="button" class="group flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl border-2 border-white/30 hover:bg-white/30 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                    <img src="{{ asset('images/angelright.svg') }}" alt="back arrow" class="w-7 h-7 group-hover:scale-110 transition-transform duration-300">
                </button>
                <h1 class="text-4xl lg:text-5xl font-black text-white drop-shadow-lg">{{ __('Confirm and pay') }}</h1>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-b from-gray-50 to-white -mt-10 relative z-10">
        <div class="px-5 sm:px-5 md:px-5 lg:px-56 xl:px-56 pb-20">
            <!-- New grid container -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                <!-- Left Column -->
                <div class="lg:col-span-7">
                    <div class="space-y-8">
                        <!-- Rare Find Banner - Transformed to Gradient Card -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-amber-500 to-orange-500 rounded-3xl blur-xl opacity-20 group-hover:opacity-30 transition-opacity duration-300"></div>
                            <div class="relative bg-gradient-to-br from-amber-50 via-orange-50 to-amber-50 border-2 border-amber-200 rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300">
                                <div class="flex items-center justify-between gap-6">
                                    <div>
                                        <p class="text-2xl font-black text-gray-900 mb-2">{{ __('An absolute gem!') }}</p>
                                        <p class="text-lg text-gray-700">{{ __('This place is usually booked.') }}</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center shadow-lg transform group-hover:scale-110 group-hover:rotate-3 transition-all duration-300">
                                            <img src="{{ asset('images/tag.svg') }}" alt="Rare find icon" class="w-9 h-9 brightness-0 invert">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Trip Details Card -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary rounded-3xl blur-xl opacity-10 group-hover:opacity-20 transition-opacity duration-300"></div>
                            <div class="relative bg-white border-2 border-primary/20 rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300">
                                <div class="flex items-center gap-4 mb-8">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <h2 class="text-2xl lg:text-3xl font-black text-gray-900">{{ __('Your trip') }}</h2>
                                </div>

                                <div class="space-y-6 divide-y divide-gray-100" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                    <!-- Dates Section -->
                                    @if(request()->type == "1")
                                        <div class="flex justify-between items-start pt-6 first:pt-0">
                                            <div class="{{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                                                <p class="text-lg font-black text-gray-900 mb-2">{{ __('Dates') }}</p>
                                                <p id="date" class="text-lg text-gray-700">{{request()->booked_date}}</p>
                                                <input data-available-dates="{{ json_encode($experienceDates) }}" type="hidden" name="date_input" id="date_input" value="{{request()->booked_date}}">
                                            </div>
                                            <button type="button" id="date-edit-btn-experience"
                                                class="group px-6 py-3 bg-gradient-to-r from-primary to-secondary text-white font-bold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300">
                                                {{ __('Edit') }}
                                            </button>
                                        </div>
                                    @else
                                        <div class="flex justify-between items-start pt-6 first:pt-0">
                                            <div class="{{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}">
                                                <p class="text-lg font-black text-gray-900 mb-2">{{ __('Dates') }}</p>
                                                <p id="dateRange" class="text-lg text-gray-700">{{request()->booked_date}}</p>
                                                <input data-available-dates="{{ json_encode($experienceDates) }}" type="hidden" name="date_range_input" id="date_range_input" value="{{request()->booked_date}}">
                                            </div>
                                            <button type="button" id="date-edit-btn-stay"
                                                class="group px-6 py-3 bg-gradient-to-r from-primary to-secondary text-white font-bold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300">
                                                {{ __('Edit') }}
                                            </button>
                                        </div>
                                    @endif

                                    <!-- Guests Section with Dropdown -->
                                    <div x-data="{
                                        open: false,
                                        males: 0,
                                        females: 0,
                                        children: 0,
                                        totalMaxGuests: {{ request()->type == '1' ? $experience['guests_count']['experience']['max_guests'] : $experience['guests_count']['stay']['max_guests'] }},
                                        get totalGuests() { return this.males + this.females + this.children; },

                                        init() {
                                            document.addEventListener('click', (e) => {
                                                if (!this.$el.contains(e.target)) {
                                                    this.open = false;
                                                }
                                            })
                                        }
                                    }" class="relative pt-6">
                                        <div class="flex justify-between items-start">
                                            <div class="cursor-pointer flex-1" @click.stop="open = !open">
                                                <p class="text-lg font-black text-gray-900 mb-2">{{ __('Guests') }}</p>
                                                <p class="text-lg text-gray-700"
                                                    x-text="(() => {
                                                    let parts = [];
                                                    if (document.dir === 'ltr') {
                                                        if (males > 0) parts.push(males + ' Male');
                                                        if (females > 0) parts.push(females + ' Female');
                                                        if (children > 0) parts.push(children + ' Child');
                                                        return parts.length ? parts.join(' - ') : 'Select Guests';
                                                    } else {
                                                        if (males > 0) parts.push(males + ' ذكر');
                                                        if (females > 0) parts.push(females + ' أنثى');
                                                        if (children > 0) parts.push(children + ' طفل');
                                                        return parts.length ? parts.join(' - ') : 'اختر الضيوف';
                                                    }
                                                })()">
                                                    {{ __('Select number of guests') }}
                                                </p>
                                            </div>
                                            <button type="button" @click.stop="open = !open"
                                                class="group px-6 py-3 bg-gradient-to-r from-primary to-secondary text-white font-bold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300">
                                                {{ __('Edit') }}
                                            </button>
                                        </div>

                                        <!-- Huge Dropdown with Gradient Icons -->
                                        <div x-show="open" @click.outside="open = false"
                                            x-transition:enter="transition ease-out duration-300"
                                            x-transition:enter-start="opacity-0 transform scale-95 -translate-y-4"
                                            x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                                            x-transition:leave="transition ease-in duration-200"
                                            x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                                            x-transition:leave-end="opacity-0 transform scale-95 -translate-y-4"
                                            class="absolute {{ app()->getLocale() === 'ar' ? 'left-0' : 'right-0' }} mt-4 w-full max-w-md bg-white border-2 border-primary/20 rounded-2xl p-6 z-50 shadow-card">

                                            <div class="space-y-6">
                                                <!-- Males -->
                                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                                                    <span class="text-lg font-bold text-gray-900">{{ __('Males') }}</span>
                                                    <div class="flex items-center gap-4">
                                                        <button type="button"
                                                            @click="males > 0 ? males-- : null; window.confirmPay.updateGuestPrices(males, females, children)"
                                                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 text-gray-700 flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-gray-300">-</button>
                                                        <span class="w-12 text-center text-xl font-black text-gray-900" x-text="males"></span>
                                                        <button type="button"
                                                            @click="totalGuests < totalMaxGuests ? males++ : null; window.confirmPay.updateGuestPrices(males, females, children)"
                                                            :class="{'opacity-50': totalGuests >= totalMaxGuests}"
                                                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-primary/30">+</button>
                                                    </div>
                                                </div>

                                                <!-- Females -->
                                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-pink-50 to-rose-50 rounded-xl border border-pink-100">
                                                    <span class="text-lg font-bold text-gray-900">{{ __('Females') }}</span>
                                                    <div class="flex items-center gap-4">
                                                        <button type="button"
                                                            @click="females > 0 ? females-- : null; window.confirmPay.updateGuestPrices(males, females, children)"
                                                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 text-gray-700 flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-gray-300">-</button>
                                                        <span class="w-12 text-center text-xl font-black text-gray-900" x-text="females"></span>
                                                        <button type="button"
                                                            @click="totalGuests < totalMaxGuests ? females++ : null; window.confirmPay.updateGuestPrices(males, females, children)"
                                                            :class="{'opacity-50': totalGuests >= totalMaxGuests}"
                                                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-primary/30">+</button>
                                                    </div>
                                                </div>

                                                <!-- Children -->
                                                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl border border-green-100">
                                                    <span class="text-lg font-bold text-gray-900">{{ __('Childrens') }}</span>
                                                    <div class="flex items-center gap-4">
                                                        <button type="button"
                                                            @click="children > 0 ? children-- : null; window.confirmPay.updateGuestPrices(males, females, children)"
                                                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 text-gray-700 flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-gray-300">-</button>
                                                        <span class="w-12 text-center text-xl font-black text-gray-900" x-text="children"></span>
                                                        <button type="button"
                                                            @click="totalGuests < totalMaxGuests ? children++ : null; window.confirmPay.updateGuestPrices(males, females, children)"
                                                            :class="{'opacity-50': totalGuests >= totalMaxGuests}"
                                                            class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-primary/30">+</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('guests')
                                        <span class="text-red-500 text-sm block mt-1">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Extra Services Card -->
                        @if($experience['amenities'])
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary rounded-3xl blur-xl opacity-10 group-hover:opacity-20 transition-opacity duration-300"></div>
                            <div class="relative bg-white border-2 border-primary/20 rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300">
                                <div class="flex items-center gap-4 mb-8">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                    </div>
                                    <h2 class="text-2xl lg:text-3xl font-black text-gray-900">{{ __('Extra Services') }}</h2>
                                </div>

                                <div class="space-y-4">
                                    @foreach($experience['amenities'] as $amenity)
                                        <div class="relative group/item">
                                            <div class="absolute inset-0 bg-gradient-to-r from-primary/5 to-secondary/5 rounded-2xl opacity-0 group-hover/item:opacity-100 transition-opacity duration-300"></div>
                                            <div class="relative flex justify-between items-center p-6 bg-gradient-to-r from-gray-50 to-white border-2 border-gray-100 rounded-2xl hover:border-primary/30 transition-all duration-300">
                                                <div class="flex items-center gap-4">
                                                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-xl flex items-center justify-center shadow-md">
                                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                    <div>
                                                        <span class="text-lg font-bold text-gray-900">{{ $amenity['name'] }}</span>
                                                        <span class="block text-xl font-black text-primary">{{ currencyConvert($amenity['price_after']) }}</span>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-4">
                                                    <button type="button" onclick="updateQuantity('{{ $amenity['name'] }}', -1)"
                                                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-gray-100 to-gray-200 text-gray-700 flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-gray-300">
                                                        <span class="text-2xl">-</span>
                                                    </button>
                                                    <span id="{{ $amenity['name'] }}-quantity" class="text-xl font-black text-gray-900 w-12 text-center">0</span>
                                                    <button type="button" onclick="updateQuantity('{{ $amenity['name'] }}', 1)" id="{{ $amenity['name'] }}-plus"
                                                        class="w-12 h-12 rounded-xl bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-bold text-xl hover:scale-110 hover:shadow-lg transition-all duration-300 border-2 border-primary/30">
                                                        <span class="text-2xl">+</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Notes Card -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary rounded-3xl blur-xl opacity-10 group-hover:opacity-20 transition-opacity duration-300"></div>
                            <div class="relative bg-white border-2 border-primary/20 rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300">
                                <div class="flex items-center gap-4 mb-6">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-secondary rounded-2xl flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </div>
                                    <h2 class="text-2xl lg:text-3xl font-black text-gray-900">{{ __('Notes For Host') }}</h2>
                                </div>
                                <textarea name="notes_for_host" class="w-full border-2 border-gray-200 rounded-2xl p-6 h-40 focus:ring-2 focus:ring-primary/20 focus:border-primary text-lg hover:border-primary/50 transition-colors duration-300"
                                    placeholder="{{ __('Write any special requirements or timing of stay') }}"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Payment Summary Card -->
                <div class="lg:col-span-5">
                    <div class="sticky top-8">
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary rounded-3xl blur-xl opacity-20 group-hover:opacity-30 transition-opacity duration-300"></div>
                            <div class="relative bg-white border-2 border-primary/20 rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300">
                                <!-- Tour Info -->
                                <div class="mb-8">
                                    <div class="flex items-start gap-6 mb-8 p-6 bg-gradient-to-br from-gray-50 to-white rounded-2xl border-2 border-gray-100">
                                        <img src="{{ isset($experience['image']['path_thumbnail']) ? $experience['image']['path_thumbnail'] : asset('images/placeholder.png') }}" alt="Tour"
                                            class="w-28 h-28 rounded-2xl object-cover shadow-lg border-2 border-white" />
                                        <div class="flex-1">
                                            <h3 class="font-black text-gray-900 text-xl mb-3 leading-tight">
                                                {{ $experience['title'].' ('.$experience['type_print'].')' }}</h3>
                                            <div class="space-y-2">
                                                <span class="block text-gray-600 font-semibold">{{ $experience['host']['name'] }}</span>
                                                <div class="flex flex-wrap gap-3 text-sm">
                                                    <div class="flex items-center gap-1.5 text-gray-600">
                                                        <img src="{{asset('images/location.svg') }}" alt="" class="w-4 h-4">
                                                        <span class="font-medium">{{ $experience['city'] }}</span>
                                                    </div>
                                                    <div class="flex items-center gap-1.5">
                                                        <img src="{{ asset('images/star1.svg') }}" alt="" class="w-4 h-4">
                                                        <span class="font-bold text-gray-900">{{ $experience['rate'] }}</span>
                                                        <span class="text-gray-600">({{ $experience['reviews_count'] }})</span>
                                                    </div>
                                                </div>
                                                @if(request()->type == '1')
                                                    <div class="flex items-center gap-2 pt-2">
                                                        <span id="current-price-display" class="text-xl font-black text-primary">{{currencyConvert($experience['experience_price']) }}</span>
                                                        <span class="text-gray-600 font-semibold">/ {{$experience['price_unit'] }}</span>
                                                        <span id="special-price-indicator" class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-1 rounded-lg hidden">{{ __('Special Price!') }}</span>
                                                    </div>
                                                @else
                                                    <div class="flex items-center gap-2 pt-2">
                                                        <span class="text-xl font-black text-primary">{{currencyConvert($experience['stay_price']) }}</span>
                                                        <span class="text-gray-600 font-semibold">/ {{$experience['price_unit'] }}</span>
                                                    </div>
                                                @endif
                                                @if(request()->type == '2' && $experience['full_day_allow_special_price'] )
                                                    <div class="flex items-center gap-2 pt-1">
                                                        <span class="text-lg font-black text-amber-600">{{currencyConvert($experience['full_day_special_price_after']) }}</span>
                                                        <span class="text-gray-600 font-semibold">/ {{$experience['price_unit'] }}</span>
                                                        <span class="text-xs font-bold text-amber-600 bg-amber-100 px-2 py-1 rounded-lg">{{ __('Special Price!') }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Price Breakdown -->
                                    <div class="price-breakdown space-y-6">
                                        <div class="space-y-4 p-6 bg-gradient-to-br from-primary/5 to-secondary/5 rounded-2xl border-2 border-primary/10">
                                            <div class="flex justify-between text-gray-900 text-lg font-semibold">
                                                <span id="per-night-calculation"></span>
                                                <span id="total-nights"></span>
                                            </div>

                                            <div class="extra-service space-y-4">
                                                <div class="flex items-center gap-3 pt-4 border-t-2 border-primary/10">
                                                    <div class="w-8 h-8 bg-gradient-to-br from-primary to-secondary rounded-lg flex items-center justify-center">
                                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" />
                                                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd" />
                                                        </svg>
                                                    </div>
                                                    <p class="text-xl font-black text-gray-900">{{ __('Your Services') }}</p>
                                                </div>
                                                <div id="extra-services-breakdown" class="space-y-3 text-gray-900">
                                                </div>
                                                <div class="flex justify-between text-primary pt-4 border-t-2 border-primary/20">
                                                    <span class="text-xl font-black">{{ __('Your total') }}</span>
                                                    <span id="total-extra-services" class="text-xl font-black">{{ currencyConvert(0) }}</span>
                                                </div>
                                                <div id="discount-amount-span" class="hidden flex justify-between text-green-600 pt-2">
                                                    <span class="text-lg font-bold">{{ __('discount') }}</span>
                                                    <span id="discount-amount" class="text-lg font-bold">- {{ currencyConvert(0) }}</span>
                                                </div>
                                            </div>

                                            <div class="pt-6 border-t-2 border-primary/20 flex justify-between">
                                                <span class="text-2xl font-black text-primary">{{ __('Total Amount') }}</span>
                                                <div class="text-right">
                                                    <span id="total-amount" class="text-2xl font-black text-primary">{{ currencyConvert(0) }}</span>
                                                    <span id="total-amount-after-discount" class="hidden text-2xl font-black text-primary">{{ currencyConvert(0) }}</span>
                                                    <input type="hidden" name="total-amount-input" id="total-amount-input" value="">
                                                    <input type="hidden" name="total-amount-input" id="total-amount-input-after-discount" value="" disabled class="hidden">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Promo Code -->
                                <div class="mt-8 p-6 bg-gradient-to-br from-amber-50 to-orange-50 rounded-2xl border-2 border-amber-200" id="promo-section">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="w-10 h-10 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center shadow-md">
                                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                            </svg>
                                        </div>
                                        <label class="text-xl font-black text-gray-900">{{ __('Promo Code') }}</label>
                                    </div>
                                    <div class="flex gap-3">
                                        <input type="text" name="promo_code" id="promo_code_input"
                                            class="flex-1 text-base text-gray-900 border-2 border-amber-300 rounded-xl px-4 py-4 focus:border-amber-500 focus:ring-2 focus:ring-amber-200 placeholder:text-gray-500 font-semibold"
                                            placeholder="{{ __('Write your promo code') }}" />
                                        <button type="button" id="apply-promo-btn"
                                            class="px-8 py-4 bg-gradient-to-r from-amber-400 to-orange-500 text-white font-bold rounded-xl hover:shadow-lg hover:scale-105 transition-all duration-300 border-2 border-amber-500">
                                            {{ __('Apply') }}
                                        </button>
                                    </div>
                                    <span class="text-red-500 text-sm mt-2 block font-semibold" id="promo-error"></span>
                                    <span class="text-green-600 text-sm mt-2 block font-semibold" id="promo-success"></span>
                                    @error('promo_code')
                                        <span class="text-red-500 text-sm block mt-2 font-semibold">{{ $message }}</span>
                                    @enderror
                                </div>

                                @if (!authUser())
                                    <div class="mt-8">
                                        <a href="#"
                                            class="login-btn group relative block w-full overflow-hidden">
                                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary"></div>
                                            <div class="absolute inset-0 bg-gradient-to-r from-secondary to-primary opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            <span class="relative block px-8 py-6 text-center text-xl font-black text-white rounded-2xl border-2 border-primary/30 shadow-lg group-hover:shadow-xl group-hover:scale-[1.02] transition-all duration-300">
                                                {{ __('Login to book') }}
                                            </span>
                                        </a>
                                    </div>
                                @elseif (authUSer()->isCompleteProfileUser())
                                    <div class="mt-8">
                                        <a href="{{ route('profile.index') }}"
                                            class="group relative block w-full overflow-hidden">
                                            <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary"></div>
                                            <div class="absolute inset-0 bg-gradient-to-r from-secondary to-primary opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                            <span class="relative block px-8 py-6 text-center text-xl font-black text-white rounded-2xl border-2 border-primary/30 shadow-lg group-hover:shadow-xl group-hover:scale-[1.02] transition-all duration-300">
                                                {{ __('Complete profile to book') }}
                                            </span>
                                        </a>
                                    </div>
                                @else
                                    <!-- MASSIVE Pay Button -->
                                    <button type="submit" id="pay-now-button"
                                        class="group relative w-full mt-8 overflow-hidden">
                                        <div class="absolute inset-0 bg-gradient-to-r from-primary to-secondary"></div>
                                        <div class="absolute inset-0 bg-gradient-to-r from-secondary to-primary opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                        <div class="absolute inset-0 bg-white/20 translate-x-[-100%] group-hover:translate-x-[100%] transition-transform duration-700"></div>
                                        <span class="relative block px-8 py-6 text-center text-xl font-black text-white rounded-2xl border-2 border-primary/30 shadow-lg group-hover:shadow-2xl group-hover:scale-[1.02] transition-all duration-300">
                                            @if (authUser()->type == App\Enum\UserType::COMPANY->value)
                                                {{ __('Book Now') }}
                                            @else
                                                {{__('Pay Now') }}
                                            @endif
                                        </span>
                                    </button>
                                    @error('dates')
                                        <span class="text-red-500 text-sm font-semibold block mt-2" id="dates-error">{{ $message }}</span>
                                        <script>
                                            document.getElementById('pay-now-button').scrollIntoView({
                                                behavior: 'smooth',
                                                block: 'center'
                                            });
                                        </script>
                                    @enderror
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    window.currency = "{{ session('currency') ?? 'SAR' }}";
    window.conversionRates = {
        USD: {{ App\Models\Configuration::get('USD') }},
        EUR: {{ App\Models\Configuration::get('EUR') }},
        CNY: {{ App\Models\Configuration::get('CNY') }}
    };

    function currencyConvert(amount) {
    const currency = window.currency || 'SAR';

    if (currency.toUpperCase() === 'SAR') {
        return amount.toFixed(2) + ' ' + currency;
    } else {
        const rate = (window.conversionRates && window.conversionRates[currency]) || 1;
        const convertedAmount = Math.round(amount * rate * 100) / 100;
        return convertedAmount.toFixed(2) + ' ' + currency;
    }
}

</script>
<script>
    class ConfirmPay {
        constructor() {
            this.isExperience = {{ request()->type == '1' ? 'true' : 'false' }}; // Add this line
            this.totalNightsPrice = 0;
            this.services = {};
            @foreach($experience['amenities'] as $amenity)
                this.services['{{ $amenity['name'] }}'] = {
                    id: {{ $amenity['id'] }},
                    price: {{ $amenity['price_after'] }},
                    quantity: 0,
                    maxQuantity: {{ $amenity['available_quantity'] }},
                };
            @endforeach
            this.basePrice = 384.5;
            this.hasSpecialPrice = this.isExperience ? {{ $experience['day_use_allow_special_price'] ? 'true' : 'false' }} : {{ $experience['full_day_allow_special_price'] ? 'true' : 'false' }};
            this.specialDays = this.isExperience ? {!! json_encode($experience['day_use_days_selected'] ?? []) !!} : {!! json_encode($experience['full_day_days_selected'] ?? []) !!};
            this.specialPrice = this.isExperience ?
                {{ $experience['day_use_special_price_after'] ? $experience['day_use_special_price_after'] : 'null' }} :
                {{ $experience['full_day_special_price_after'] ? $experience['full_day_special_price_after'] : 'null' }};
            this.regularPrice = this.isExperience ? {{ $experience['experience_price'] }} : {{ $experience['stay_price'] }};

            this.guestPrices = {
                male: {{ request()->type == '1' ? $experience['experience_price'] : $experience['stay_price'] }},
                female: {{ request()->type == '1' ? $experience['experience_price'] : $experience['stay_price'] }},
                child: {{ request()->type == '1' ? $experience['experience_price'] : $experience['stay_price'] }},
            };
            this.guestTotals = {
                males: 0,
                females: 0,
                children: 0
            };
        }

        init() {
            if (document.getElementById("date")) {
                this.initializeDatePickerExperience();
            } else if (document.getElementById("dateRange")) {
                this.initializeDatePickerStay();
            }
            this.initializeGuestCounter();
            this.updateTotals();
            this.bindEvents();

            // Initialize price display for experience bookings
            if (this.isExperience) {
                const initialDate = document.getElementById("date_input")?.value;
                if (initialDate) {
                    const date = new Date(initialDate);
                    const priceForDate = this.getPriceForDate(date);
                    this.updatePriceDisplay(date, priceForDate);
                }
            }
        }

        formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        isSpecialPriceDay(date) {
            if (!this.hasSpecialPrice || !this.specialDays || !this.specialPrice) {
                return false;
            }
            const dayOfWeek = date.getDay(); // 0=Sunday, 1=Monday, etc.
            return Array.isArray(this.specialDays) && this.specialDays.includes(dayOfWeek);
        }

        getPriceForDate(date) {
            return this.isSpecialPriceDay(date) ? this.specialPrice : this.regularPrice;
        }


        bindEvents() {
            // Bind all quantity update buttons
            document
                .querySelectorAll('[onclick*="updateQuantity"]')
                .forEach((button) => {
                    const service = button.getAttribute("onclick").split("'")[1];
                    const change = parseInt(
                        button.getAttribute("onclick").split(",")[1]
                    );
                    button.onclick = () => this.updateQuantity(service, change);
                });

            // Bind guest popup toggle
            document
                .querySelectorAll('[onclick*="toggleGuestPopup"]')
                .forEach((button) => {
                    button.onclick = () => this.toggleGuestPopup();
                });
        }


        initializeDatePickerExperience() {
            const self = this;
            const initialDate = document.getElementById("date_input").value;
            const hasArrivalTime = '{{ request()->arrival_time }}' !== '';

            const datePickrExperience = flatpickr("#date", {
                dateFormat: "Y-m-d",
                minDate: "today",
                inline: false,
                mode: "single",
                enable: hasArrivalTime ? [function(date) { return true; }] : window.availableDatesExperience,
                closeOnSelection: true,
                defaultDate: initialDate,
                onClose: function(selectedDates) {
                    if (selectedDates.length === 1) {
                        document.getElementById("date").textContent = self.formatDate(selectedDates[0]);
                        document.getElementById("date_input").value = self.formatDate(selectedDates[0]);
                        self.updateNightCount(selectedDates[0], selectedDates[0]);
                    }
                }
            });

            if (initialDate) {
                const date = new Date(initialDate);
                this.updateNightCount(date, date);
            }

            document.getElementById("date-edit-btn-experience")?.addEventListener("click", () => datePickrExperience.open());
        }

        initializeDatePickerStay() {
            const self = this;
            const dateRange = document.getElementById("date_range_input").value;
            const [startDate, endDate] = dateRange.split(' to ');
            const hasArrivalTime = '{{ request()->arrival_time }}' !== '';

            const datePickrStay = flatpickr("#dateRange", {
                mode: "range",
                dateFormat: "Y-m-d",
                minDate: "today",
                inline: false,
                enable: hasArrivalTime ? [function(date) { return true; }] : window.availableDatesStay,
                closeOnSelection: true,
                defaultDate: [startDate, endDate],
                onClose: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        const startDate = selectedDates[0];
                        const endDate = selectedDates[1];
                        if (startDate.getTime() === endDate.getTime()) {
                            document.getElementById("dateRange").textContent = `{{ request()->booked_date }}`;
                            document.getElementById("date_range_input").value = `{{ request()->booked_date }}`;
                            datePickrStay.setDate(`{{ request()->booked_date }}`);
                        } else {
                            document.getElementById("dateRange").textContent =
                                `${self.formatDate(startDate)} to ${self.formatDate(endDate)}`;
                            document.getElementById("date_range_input").value =
                                `${self.formatDate(startDate)} to ${self.formatDate(endDate)}`;
                            self.updateNightCount(startDate, endDate);
                        }
                    }
                }
            });

            // Calculate initial price if dates exist
            if (startDate && endDate) {
                this.updateNightCount(new Date(startDate), new Date(endDate));
            }

            document.getElementById("date-edit-btn-stay")?.addEventListener("click", () => datePickrStay.open());
        }

        initializeGuestCounter() {
            // Initialize popup click handler
            document.getElementById("guest-popup")?.addEventListener("click", (e) => {
                if (e.target.id === "guest-popup") {
                    this.toggleGuestPopup();
                }
            });

            // Initialize decrease buttons
            document.querySelectorAll('.decrease-guest').forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    const type = button.dataset.type;
                    let countElement = document.getElementById(`${type}-count`);
                    let currentCount = parseInt(countElement.textContent) || 0;
                    if (currentCount > 0) {
                        countElement.textContent = currentCount - 1;
                        this.updateGuestCount();
                    }
                });
            });

            // Initialize increase buttons
            document.querySelectorAll('.increase-guest').forEach(button => {
                button.addEventListener('click', (e) => {
                    e.preventDefault();
                    const type = button.dataset.type;
                    let countElement = document.getElementById(`${type}-count`);
                    let currentCount = parseInt(countElement.textContent) || 0;
                    countElement.textContent = currentCount + 1;
                    this.updateGuestCount();
                });
            });
        }

        updateNightCount(startDate, endDate) {
            if(!this.isExperience) {
                const oneDay = 24 * 60 * 60 * 1000;
                const diffDays = Math.round(Math.abs((endDate - startDate) / oneDay));
                let nightsTotal = 0;
                let hasSpecialPricing = false;

                for (let i = 0; i < diffDays; i++) {
                    const currentDate = new Date(startDate);
                    currentDate.setDate(startDate.getDate() + i);
                    const nightPrice = this.getPriceForDate(currentDate);
                    if (this.isSpecialPriceDay(currentDate)) {
                        hasSpecialPricing = true;
                    }
                    nightsTotal += nightPrice;
                }

                this.totalNightsPrice = nightsTotal;

                let calculationText = '';
                if (hasSpecialPricing) {
                    const pricePeriods = [];
                    let currentPeriod = null;

                    for (let i = 0; i < diffDays; i++) {
                        const currentDate = new Date(startDate);
                        currentDate.setDate(startDate.getDate() + i);
                        const nightPrice = this.getPriceForDate(currentDate);
                        const isSpecial = this.isSpecialPriceDay(currentDate);

                        if (!currentPeriod || currentPeriod.price !== nightPrice) {
                            if (currentPeriod) {
                                pricePeriods.push(currentPeriod);
                            }
                            currentPeriod = {
                                price: nightPrice,
                                count: 1,
                                isSpecial: isSpecial
                            };
                        } else {
                            currentPeriod.count++;
                        }
                    }

                    if (currentPeriod) {
                        pricePeriods.push(currentPeriod);
                    }

                    const periodTexts = pricePeriods.map(period => {
                        const priceText = `<span dir="ltr">${currencyConvert(period.price)}</span> &times; <span dir="ltr">${period.count}</span> {{ __('nights') }}`;
                        return period.isSpecial ? `${priceText} {{ __('(Special Price)') }}` : priceText;
                    });

                    calculationText = periodTexts.join('<br>');
                } else {
                    calculationText = `<span dir="ltr">${currencyConvert(this.regularPrice)}</span> &times; <span dir="ltr">${diffDays}</span> {{ __('nights') }}`;
                }

                document.getElementById("per-night-calculation").innerHTML = calculationText;
                document.getElementById("total-nights").textContent = `${currencyConvert(nightsTotal)}`;
                this.updateTotals();
            } else {
                const selectedDate = startDate;
                const priceForDate = this.getPriceForDate(selectedDate);

                const oldMalePrice = this.guestPrices.male;
                const oldFemalePrice = this.guestPrices.female;
                const oldChildPrice = this.guestPrices.child;

                this.guestPrices = {
                    male: priceForDate,
                    female: priceForDate,
                    child: priceForDate,
                };

                const currentMales = this.guestTotals.males > 0 ? Math.round(this.guestTotals.males / oldMalePrice) : 0;
                const currentFemales = this.guestTotals.females > 0 ? Math.round(this.guestTotals.females / oldFemalePrice) : 0;
                const currentChildren = this.guestTotals.children > 0 ? Math.round(this.guestTotals.children / oldChildPrice) : 0;

                this.updatePriceDisplay(selectedDate, priceForDate);

                this.updateGuestPrices(currentMales, currentFemales, currentChildren);
            }
        }

        updatePriceDisplay(selectedDate, priceForDate) {
            const priceDisplayElement = document.getElementById('current-price-display');
            if (priceDisplayElement) {
                priceDisplayElement.textContent = currencyConvert(priceForDate);
            }

            const specialPriceIndicator = document.getElementById('special-price-indicator');
            if (specialPriceIndicator) {
                if (this.isSpecialPriceDay(selectedDate)) {
                    specialPriceIndicator.classList.remove('hidden');
                } else {
                    specialPriceIndicator.classList.add('hidden');
                }
            }
        }

        toggleGuestPopup() {
            const popup = document.getElementById("guest-popup");
            popup?.classList.toggle("hidden");
            this.updateGuestCount();
        }

        updateGuestCount() {
            const males = parseInt(
                document.getElementById("males-count")?.innerText || "0"
            );
            const females = parseInt(
                document.getElementById("females-count")?.innerText || "0"
            );
            const children = parseInt(
                document.getElementById("children-count")?.innerText || "0"
            );
            const totalGuests = males + females + children;
            document.getElementById(
                "guest-count"
            ).innerText = `${totalGuests} guests`;
        }

        updateGuestPrices(males, females, children) {
            this.guestTotals.males = males * this.guestPrices.male;
            this.guestTotals.females = females * this.guestPrices.female;
            this.guestTotals.children = children * this.guestPrices.child;

            // Update hidden inputs
            document.getElementById('males_input').value = males;
            document.getElementById('females_input').value = females;
            document.getElementById('children_input').value = children;

            this.updateTotals();
        }

        updateQuantity(service, change) {
            if (!this.services[service]) return;

            if (change > 0 && this.services[service].quantity >= this.services[service].maxQuantity) {
                return;
            }
            const newQuantity = Math.max(
                0,
                this.services[service].quantity + change
            );
            this.services[service].quantity = newQuantity;
            const quantityElement = document.getElementById(`${service}-quantity`);
            if (quantityElement) {
                quantityElement.textContent = newQuantity;
            }
            this.updateButtonStyles(service);

            // Update services hidden input
            document.getElementById('services_input').value = JSON.stringify(this.services);

            this.updateTotals();
        }

        updateButtonStyles(service) {
            const plusButton = document.getElementById(`${service}-plus`);
            if (!plusButton) return;
            if (this.services[service].quantity >= this.services[service].maxQuantity) {
                plusButton.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                plusButton.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }

        updateTotals() {
            const extraServicesContainer = document.getElementById(
                "extra-services-breakdown"
            );
            let extraServicesHTML = "";
            let extraServicesTotal = 0;

            if(!this.isExperience) {
                extraServicesHTML += `
                <div class="flex justify-between font-semibold">
                    <span>{{ __('Nights total') }}</span>
                    <span>${currencyConvert(this.totalNightsPrice)}</span>
                </div>
            `;
                extraServicesTotal += this.totalNightsPrice;
            }

            // Add guest prices to the breakdown
            const guestTotal = this.guestTotals.males + this.guestTotals.females + this.guestTotals.children;
            if (guestTotal > 0) {
                if (this.guestTotals.males > 0 && this.isExperience) {
                    extraServicesHTML += `
                    <div class="flex justify-between font-semibold">
                        <span>{{ __('Males') }} (${this.guestTotals.males / this.guestPrices.male} x ${currencyConvert(this.guestPrices.male)})</span>
                        <span>${currencyConvert(this.guestTotals.males)}</span>
                    </div>
                `;
                }
                if (this.guestTotals.females > 0 && this.isExperience) {
                    extraServicesHTML += `
                    <div class="flex justify-between font-semibold">
                        <span>{{ __('Females') }} (${this.guestTotals.females / this.guestPrices.female} x ${currencyConvert(this.guestPrices.female)})</span>
                        <span>${currencyConvert(this.guestTotals.females)}</span>
                    </div>
                `;
                }
                if (this.guestTotals.children > 0 && this.isExperience) {
                    extraServicesHTML += `
                    <div class="flex justify-between font-semibold">
                        <span>{{ __('Childrens') }} (${this.guestTotals.children / this.guestPrices.child} x ${currencyConvert(this.guestPrices.child)})</span>
                        <span>${currencyConvert(this.guestTotals.children)}</span>
                    </div>
                `;
                }
                if (this.isExperience) {
                    extraServicesTotal += guestTotal;
                }
            }

            // Add other services
            for (const [service, details] of Object.entries(this.services)) {
                if (details.quantity > 0) {
                    const serviceTotal = details.price * details.quantity;
                    extraServicesTotal += serviceTotal;
                    extraServicesHTML += `
                    <div class="flex justify-between font-semibold">
                        <span>${details.quantity} x ${service}</span>
                        <span>${currencyConvert(serviceTotal)}</span>
                    </div>
                `;
                }
            }

            extraServicesContainer.innerHTML = extraServicesHTML;
            document.getElementById(
                "total-extra-services"
            ).textContent = `${currencyConvert(extraServicesTotal)}`;
            document.getElementById(
                "total-amount"
            ).textContent = `${currencyConvert(extraServicesTotal)}`;
            document.getElementById(
                "total-amount-input"
            ).value = extraServicesTotal.toFixed(2);

            if(document.getElementById('promo_code_input').value.trim() !== '') {
                clearTimeout(window.promoDebounceTimeout);
                window.promoDebounceTimeout = setTimeout(() => {
                    applyPromoCodeAsync();
                }, 500);
            }
        }
    }

    // Initialize when DOM is loaded
    document.addEventListener("DOMContentLoaded", () => {
        // Move dataset access inside DOMContentLoaded and add null checks
        const dateInputExperience = document.getElementById('date_input');
        const dateInputStay = document.getElementById('date_range_input');

        const availableDatesExperience = dateInputExperience?.dataset?.availableDates ?
            JSON.parse(dateInputExperience.dataset.availableDates) : [];
        const availableDatesStay = dateInputStay?.dataset?.availableDates ?
            JSON.parse(dateInputStay.dataset.availableDates) : [];

        window.availableDatesExperience = availableDatesExperience;
        window.availableDatesStay = availableDatesStay;

        const confirmPay = new ConfirmPay();
        confirmPay.init();
        window.confirmPay = confirmPay;
    });

    window.updateQuantity = function(service, change) {
            window.confirmPay.updateQuantity(service, change);
        };

    async function applyPromoCodeAsync() {
        const promoInput = document.getElementById('promo_code_input');
        const promoCode = promoInput.value.trim();
        const errorEl = document.getElementById('promo-error');
        const successEl = document.getElementById('promo-success');

        errorEl.textContent = '';
        successEl.textContent = '';

        const payload = {
            experience_id: document.querySelector('input[name="experience_id"]').value,
            type: document.querySelector('input[name="type"]').value,
            time: document.querySelector('input[name="time"]').value,
            dates: document.querySelector('input[name="type"]').value == '1' ?
                [document.querySelector('input[name="date_input"]').value] :
                (function(){
                    const dateRange = document.querySelector('input[name="date_range_input"]').value.split(' to ');
                    const start = dateRange[0];
                    const end = dateRange[1];
                    function generateDateRange(start, end) {
                        const startDate = new Date(start);
                        const endDate = new Date(end);
                        const dates = [];
                        for (let dt = new Date(startDate); dt <= endDate; dt.setDate(dt.getDate()+1)) {
                            dates.push(new Date(dt).toISOString().split('T')[0]);
                        }
                        return dates;
                    }
                    const dates = generateDateRange(start, end);
                    dates.pop();
                    return dates;
                })(),
            guests: {
                males: parseInt(document.getElementById('males_input').value) || 0,
                females: parseInt(document.getElementById('females_input').value) || 0,
                children: parseInt(document.getElementById('children_input').value) || 0
            },
            extra_services: JSON.parse(document.getElementById('services_input').value || '{}'),
            promo_code: promoCode
        };

        if (!promoCode) {
            updateTotal(0);
            errorEl.textContent = '{{ __('The promo code field is required.') }}';
            document.getElementById('discount-amount-span').classList.add('hidden');
            discountAmount.textContent = `- ${currencyConvert(discount)}`;
            return;
        }

        try {
            const response = await fetch("{{ route('check-promo-code-route') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify(payload)
            });
            const obj = await response.json().then(data => ({ status: response.status, data }));
            if (obj.status >= 200 && obj.status < 300) {
                const discount = obj.data.data.discount_amount || 0;
                updateTotal(discount);
                successEl.textContent = '{{ __("Promo code applied successfully") }}';
            } else {
                updateTotal(0);
                throw new Error(obj.data.message || '{{ __("Invalid promo code") }}');
            }
        } catch (error) {
            errorEl.textContent = error.message;
            document.getElementById('discount-amount-span').classList.add('hidden');
        }
    }

    document.getElementById('apply-promo-btn').addEventListener('click', applyPromoCodeAsync);

    function updateTotal(discount) {
        const totalAmountEl = document.getElementById('total-amount');
        const totalAmountInput = document.getElementById('total-amount-input');

        const totalAmountElAfterDiscount = document.getElementById('total-amount-after-discount');
        const totalAmountInputAfterDiscount = document.getElementById('total-amount-input-after-discount');

        const discountAmount = document.getElementById('discount-amount');
        const discountSpan = document.getElementById('discount-amount-span');

        let baseTotal = parseFloat(totalAmountInput.value) || 0;
        let newTotal = baseTotal - discount;

        if (discount > 0) {
            discountSpan.classList.remove('hidden');
            discountAmount.textContent = `- ${currencyConvert(discount)}`;
        }

        totalAmountElAfterDiscount.classList.remove('hidden');
        totalAmountInputAfterDiscount.classList.remove('hidden');
        totalAmountInputAfterDiscount.removeAttribute('disabled');

        totalAmountEl.classList.add('hidden');
        totalAmountInput.classList.add('hidden');
        totalAmountInput.setAttribute('disabled', true);

        totalAmountElAfterDiscount.textContent = `${currencyConvert(newTotal)}`;
        totalAmountInputAfterDiscount.value = newTotal.toFixed(2)
    }
</script>
