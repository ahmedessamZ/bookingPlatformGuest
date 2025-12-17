<x-layout.app-layout>

    @section('page-title', __('Booking') .' | '. $experience['title'])

    @section('meta-data')
    <meta name="description" content="{{ $experience['description'] }}">
    @endsection

    <x-gallaries :images="$experience['images']" />

    <section class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62">
        <div class="bg-white" x-data="{ tab: @if($experience['type'] == app\Enum\ExperienceType::STAY->value) 'stay' @else 'experience'  @endif }">
            <!-- COMPLETELY NEW HEADER: Bold gradient design -->
            <div class="relative mb-12 overflow-hidden rounded-3xl bg-gradient-to-br from-BackgroundType via-white to-BackgroundType border-2 border-primary/20 p-8 lg:p-12">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-primary/10 to-reviews/10 rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-black mb-6 leading-tight">
                        {{ $experience['title'] }}
                    </h1>
                    <div class="flex flex-wrap items-center gap-4 mb-6">
                        <div class="flex items-center gap-3 px-5 py-3 bg-white rounded-2xl shadow-md">
                            <i class="fas fa-user-circle text-primary text-xl"></i>
                            <div>
                                <p class="text-xs text-customgray">{{ __('Hosted by') }}</p>
                                <p class="text-base font-bold text-black">{{ $experience['host']['name'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3 px-5 py-3 bg-white rounded-2xl shadow-md">
                            <i class="fas fa-map-marker-alt text-reviews text-xl"></i>
                            <div>
                                <p class="text-xs text-customgray">{{ __('Location') }}</p>
                                <p class="text-base font-bold text-black">{{ $experience['city'] }}</p>
                            </div>
                        </div>
                    </div>
                    @if(!empty($experience['host']['language']))
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="text-sm font-bold text-customgray">{{ __('Host Languages') }}:</span>
                        @foreach ($experience['host']['language'] as $language)
                            <span class="px-4 py-2 bg-gradient-to-r from-primary/10 to-reviews/10 border-2 border-primary/30 rounded-xl text-sm font-bold text-black shadow-sm">
                                {{ $language['language_name']}}
                                <span class="text-primary mx-1">&bull;</span>
                                {{App\Enum\HostLanguage::getHostLanguageLevel($language['proficiency_level']) }}
                            </span>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            <!-- MASSIVE NEW TABS - Card style -->
            <div class="flex justify-center mb-12">
                <div class="inline-flex bg-BackgroundType p-2 rounded-2xl shadow-lg gap-3 border-2 border-primary/20">
                    @if (in_array($experience['type'], [app\Enum\ExperienceType::EXPERIENCE->value, app\Enum\ExperienceType::EXPERIENCE_AND_STAY->value]))
                    <button
                        class="px-10 py-4 text-lg font-black rounded-xl transition-all duration-300 transform hover:scale-105"
                        :class="{ 'bg-gradient-to-r from-primary to-reviews text-white shadow-xl scale-105': tab === 'experience', 'bg-white text-customgray hover:bg-white/80 shadow-md': tab !== 'experience' }"
                        @click="tab = 'experience'">
                        <i class="fas fa-compass me-2"></i>
                        {{ __('Experience') }}
                    </button>
                    @endif
                    @if (in_array($experience['type'], [app\Enum\ExperienceType::STAY->value, app\Enum\ExperienceType::EXPERIENCE_AND_STAY->value]))
                    <button
                        class="px-10 py-4 text-lg font-black rounded-xl transition-all duration-300 transform hover:scale-105"
                        :class="{ 'bg-gradient-to-r from-primary to-reviews text-white shadow-xl scale-105': tab === 'stay', 'bg-white text-customgray hover:bg-white/80 shadow-md': tab !== 'stay' }"
                        @click="tab = 'stay'">
                        <i class="fas fa-hotel me-2"></i>
                        {{ __('Stay') }}
                    </button>
                    @endif
                </div>
            </div>

            <div class="bg-gradient-to-br from-white to-BackgroundType rounded-3xl p-6 lg:p-12 shadow-hover border-2 border-primary/10">

                <!-- Tab Content -->
                <div x-show="tab === 'experience'" id="experience-content">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                        <div class="col-span-7">
                            <!-- BIG INFO CARDS -->
                            <div class="grid grid-cols-2 gap-6 mb-8">
                                <div class="bg-white rounded-2xl p-6 shadow-card border-2 border-primary/20 hover:shadow-hover transition-all duration-300 transform hover:-translate-y-1">
                                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-reviews rounded-2xl flex items-center justify-center mb-4 mx-auto shadow-lg">
                                        <i class="fas fa-users text-white text-2xl"></i>
                                    </div>
                                    <p class="text-center text-base font-black text-black">{{__('From').' '.$experience['guests_count']['experience']['min_guests'].' '.__('To').' '.$experience['guests_count']['experience']['max_guests'].' '.__('Guests') }}</p>
                                </div>
                                <div class="bg-white rounded-2xl p-6 shadow-card border-2 border-reviews/20 hover:shadow-hover transition-all duration-300 transform hover:-translate-y-1">
                                    <div class="w-16 h-16 bg-gradient-to-br from-reviews to-yellow rounded-2xl flex items-center justify-center mb-4 mx-auto shadow-lg">
                                        <i class="fas fa-th-large text-white text-2xl"></i>
                                    </div>
                                    <p class="text-center text-base font-black text-black">{{$experience['category']}}</p>
                                </div>
                            </div>
                            <div>
                                <p class="text-black  relative">
                                    {!! $experience['description'] !!}
                                </p>

                                <!-- "See More"
                                <x-expand-more /> -->

                                @if (!is_null($experience['special_requests']))
                                <h3 class="font-bold text-md sm:text-lg border-t-1 border-gray-100 pt-3 mb-6">
                                    {{ __('Host Instructions') }}
                                </h3>
                                @endif
                                <div class="space-y-3 sm:space-y-5">
                                    <p class="text-black">
                                        {{ $experience['special_requests'] }}
                                    </p> <!-- "See Menu" -->
                                    @if ($experience['have_food_menu'])
                                    <x-see-menu :menu="$experience['food_menu']" />
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Right Section -->
                        <div class="col-span-5 bg-white p-4 sm:p-6 mt-6 sm:mt-8" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                            <form action="{{ route('checkout') }}" method="GET">
                                <!-- Date Input -->
                                <div class="mb-6">
                                    <label for="date"
                                        class="block text-md font-semibold text-black mb-2">
                                        {{ __('Date') }}
                                    </label>
                                    <div class="relative">
                                        <input required type="text" id="date" name="booked_date" placeholder="{{ __('Select date') }}"
                                            data-available-dates="{{ json_encode($experienceDates) }}"
                                            class="w-full px-5 py-3 border border-gray-300 text-black rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-200 placeholder-black text-start ps-5 pe-12 cursor-pointer" />
                                        <span
                                            class="absolute inset-y-0 end-4 flex items-center">
                                            <img src="{{ asset('images/Calendar.svg') }}" alt="calender">
                                        </span>
                                    </div>
                                    @error('booked_date')
                                        <span x-init="$el.scrollIntoView({behavior: 'smooth', block: 'center'})" class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Time Slots -->
                                @if(in_array($experience['type'], [\App\Enum\ExperienceType::EXPERIENCE->value,\App\Enum\ExperienceType::EXPERIENCE_AND_STAY->value] )  && !empty($experience['times']['experience']))
                                    <div class="mb-6">
                                        <label class="block text-md font-semibold text-black mb-2">
                                            {{ __('Available Times') }}
                                        </label>
                                        <div class="space-y-2">
                                            @foreach($experience['times']['experience'] as $index => $time)
                                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:border-primary transition-colors">
                                                    <input type="radio" 
                                                           name="selected_time_slot" 
                                                           value="{{ $time['original_check_in'] }} - {{ $time['original_check_out'] }}"
                                                           {{ $index === 0 ? 'checked' : '' }}
                                                           class="form-radio text-primary focus:ring-primary h-4 w-4"
                                                           required>
                                                    <span class="ml-2 text-black">
                                                        {{ $time['check_in'] }} - {{ $time['check_out'] }}
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <input type="hidden" name="experience_id" value="{{ $experience['id'] }}">
                                <input type="hidden" name="type" value="1">

                            <!-- Can't Find Suitable Date Section -->
                            <x-suitable-date />

                            <!-- Guests Select -->
                            {{-- <x-guest-select /> --}}

                                <!-- Price -->
                                <div class="text-2xl font-bold text-black mb-10">
                                    <div class="flex items-center" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                        <span> {{ currencyConvert($experience['experience_price']) }} </span>
                                        <span class="text-md text-primary mx-1">/{{ __('per person') }}</span>
                                    </div>
                                </div>

                                @if (!authUser())
                                    <a href="#"
                                        class="login-btn w-full px-5 py-4 bg-primary text-white text-md rounded-lg cursor-pointer hover:text-black focus:outline-hidden transition-colors duration-200 ease-in-out">
                                        {{ __('Login to book') }}
                                    </a>
                                @elseif (authUser()->isCompleteProfileUser())
                                    <a href="{{ route('profile.index') }}"
                                        class="w-full px-5 py-4 bg-primary text-white text-md rounded-lg cursor-pointer hover:text-black focus:outline-hidden transition-colors duration-200 ease-in-out">
                                        {{ __('Complete profile to book') }}
                                    </a>
                                @else
                                <!-- Book Button -->
                                    <button type="submit" 
                                        class="w-full px-5 py-4 bg-primary text-white text-md rounded-lg cursor-pointer hover:text-black focus:outline-hidden transition-colors duration-200 ease-in-out">
                                        {{ __('Book') }}
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <div x-show="tab === 'stay'" id="stay-content" class="mt-6">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-24">
                        <div class="col-span-7">
                            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-6 items-center justify-center gap-4 mb-4">
                                <div class="text-center p-2 col-span-2">
                                    <img src="{{ asset('images/guest.svg') }}" alt="12 Guests Maximum Image"
                                        class="mx-auto mb-2">
                                    <p class="text-sm sm:text-md font-semibold text-black">{{__('From').' '.$experience['guests_count']['stay']['min_guests'].' '.__('To').' '.$experience['guests_count']['stay']['max_guests'].' '.__('Guests') }}</p>
                                </div>
                                <div class="text-center p-2 col-span-2">
                                    <img src="{{ asset('images/time.svg') }}" alt="Full Day Image"
                                        class="mx-auto mb-2">
                                    @foreach ($experience['times']['stay'] as $time)
                                    <p class="text-sm sm:text-md font-semibold text-black">{{$time['check_in'].' '.__('To').' '.$time['check_out']}}</p>
                                    @endforeach
                                </div>
                                <div class="text-center p-2 col-span-2">
                                    <img src="{{ asset('images/farm2.svg') }}" alt="Farm Image"
                                        class="mx-auto mb-2">
                                    <p class="text-sm sm:text-md font-semibold text-black">{{$experience['category']}}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-black mb-4 relative ">
                                    {!! $experience['description_stay'] !!}
                                </p>
                                <!-- "See More"
                                <x-expand-more /> -->

                                @if (!is_null($experience['special_requests']))
                                <h3 class="font-bold text-md sm:text-lg border-t-1 border-gray-100 pt-3 mb-6">
                                    {{ __('Host Instructions') }}
                                </h3>
                                @endif

                                <div class="space-y-3 sm:space-y-5">
                                    <p class="text-black">
                                        {{ $experience['special_requests'] }}
                                    </p>
                                    <!-- "See Menu" -->
                                    @if ($experience['have_food_menu'])
                                    <x-see-menu :menu="$experience['food_menu']" />
                                    @endif
                                </div>
                            </div>
                        </div>
                            <!-- Create component for this -->
                        <div class="col-span-5 bg-white p-4 sm:p-6 mt-6 sm:mt-8" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                <!-- Date Range Input -->
                                <form action="{{ route('checkout') }}" method="GET">
                                    <div class="mb-6">
                                        <label for="dateRange"
                                            class="block text-md font-semibold text-black mb-2 text-start">
                                            {{ __('Select Stay Date') }}
                                        </label>
                                        <div class="relative">
                                            <input required type="text" id="dateRange" name="booked_date" x-ref="dateRange" placeholder="{{ __('Select date') }}"
                                                data-available-dates="{{ json_encode($experienceDates) }}"
                                                class="w-full px-5 py-3 border border-gray-300 text-black rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-200 placeholder-black cursor-pointer text-start ps-5 pr-12" />
                                            <span
                                                class="absolute inset-y-0 end-4 flex items-center">
                                                <img src="{{ asset('images/Calendar.svg') }}" alt="calendar">
                                            </span>
                                        </div>
                                        @error('booked_date')
                                            <span x-init="$el.scrollIntoView({behavior: 'smooth', block: 'center'})" class="text-red-500 text-sm mt-1">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <input type="hidden" name="experience_id" value="{{ $experience['id'] }}">
                                    <input type="hidden" name="type" value="2">
                                <!-- Can't Find Suitable Date Section -->
                                <x-suitable-date />

                                <!-- Guests Select -->
                                {{-- <x-guest-select /> --}}

                                    <div class="text-2xl font-bold text-black mb-10">
                                        <span> {{ currencyConvert($experience['stay_price']) }}</span>
                                        <span class="text-md text-primary">/ {{ __('per night') }}</span>
                                    </div>
                                    @if (!authUser())
                                        <a href="#"
                                            class="login-btn w-full px-5 py-4 bg-primary text-white text-md rounded-lg cursor-pointer hover:text-black focus:outline-hidden transition-colors duration-200 ease-in-out">
                                            {{ __('Login to book') }}
                                        </a>
                                    @elseif (authUser()->isCompleteProfileUser())
                                        <a href="{{ route('profile.index') }}"
                                            class="w-full px-5 py-4 bg-primary text-white text-md rounded-lg cursor-pointer hover:text-black focus:outline-hidden transition-colors duration-200 ease-in-out">
                                            {{ __('Complete profile to book') }}
                                        </a>
                                    @else
                                        <button type="submit"
                                            class="w-full px-5 py-4 bg-primary text-white text-md rounded-lg hover:text-black cursor-pointer focus:outline-hidden transition-colors duration-200 ease-in-out">
                                            {{ __('Book') }}
                                        </button>
                                    @endif
                                </form>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    @if(!empty($experience['host']['description']))
    <section class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62">
        <div class="bg-white rounded-3xl border-1 border-gray-200 py-6 px-2 sm:p-10 mt-6">
            <h1 class="text-2xl font-semibold mb-8 ">
                {{ __('About Host') }}
            </h1>
            <p class="text-black">
                {{ $experience['host']['description'] }}
            </p>
        </div>
    </section>
    @endif

    <x-client-reviews :experienceId="$experience['id']" />

    <x-map :experience="$experience"/>

    <div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 py-8 mt-6">
        <div class="bg-white rounded-3xl border-1 border-gray-200 py-6 px-2 sm:p-10 ">
            <h1 class="text-2xl font-semibold text-left mb-8 ">
                {{ __('Similar Experiences') }}
            </h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($similarExperiences as $similarExperience)
                <x-experiences.experience-card :experience="$similarExperience" />
                @endforeach
            </div>
        </div>
    </div>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const dateInputExperience = document.getElementById('date');
        const dateInputStay = document.getElementById('dateRange');
        
        let experienceDatePicker;
        let stayDatePicker;
        let enableAllDatesExperience;
        let enableAllDatesStay;

        // Initialize experience date picker if element exists
        if (dateInputExperience) {
            enableAllDatesExperience = JSON.parse(dateInputExperience.dataset.availableDates || '[]');
            experienceDatePicker = flatpickr("#date", {
                dateFormat: "Y-m-d",
                minDate: "today",
                inline: false,
                enable: enableAllDatesExperience,
                mode: "single",
                closeOnSelection: true,
                onClose: function(selectedDates) {
                    if (selectedDates.length === 1) {
                        dateInputExperience.value = formatDate(selectedDates[0]);
                    }
                }
            });
        }

        // Initialize stay date picker if element exists
        if (dateInputStay) {
            enableAllDatesStay = JSON.parse(dateInputStay.dataset.availableDates || '[]');
            stayDatePicker = flatpickr("#dateRange", {
                mode: "range",
                dateFormat: "Y-m-d",
                minDate: "today",
                enable: enableAllDatesStay,
                inline: false,
                closeOnSelection: true,
                onClose: function(selectedDates) {
                    if (selectedDates.length === 2) {
                        const startDate = selectedDates[0];
                        const endDate = selectedDates[1];
                        if (startDate.getTime() === endDate.getTime()) {
                            dateInputStay.value = "";
                            stayDatePicker.clear();
                        } else {
                            dateInputStay.value = `${formatDate(startDate)} to ${formatDate(endDate)}`;
                        }
                    }
                }
            });
        }

        const toggleDateTimeElements = document.querySelectorAll('#toggleDateTime');
        toggleDateTimeElements.forEach(toggle => {
            toggle.addEventListener('change', function() {
                if (experienceDatePicker && toggle.closest('#experience-content')) {
                    experienceDatePicker.set('enable', this.checked ? [function(date) { return true; }] : enableAllDatesExperience);
                }
                if (stayDatePicker && toggle.closest('#stay-content')) {
                    stayDatePicker.set('enable', this.checked ? [function(date) { return true; }] : enableAllDatesStay);
                }
                dateInputStay.value = "";
                stayDatePicker.clear();
                dateInputExperience.value = "";
                ExperienceDatePicker.clear();
            });
        });

        const formatDate = (date) => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
        };
    });
    </script>

</x-layout.app-layout>