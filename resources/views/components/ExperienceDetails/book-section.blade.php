<section class=" px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62">
    <div class="bg-white" x-data="{ tab: 'experience' }">
        <!-- Header Section -->
        <div class="header-section mb-10 md:mb-20">
            <h1 class="text-xl sm:text-2xl md:text-3xl lg:text-3xl font-semibold mb-3">
                {{ $title }}
            </h1>
            <div
                class="flex flex-col sm:flex-row justify-between items-start sm:items-center text-gray-500 text-sm sm:text-md space-y-8 space-x-8 sm:space-y-0">
                <div class="flex flex-wrap items-center space-x-2">
                    <span> {{ __('Experience hosted by') }} {{ $host }}</span>
                    <span class="text-gray-500 hidden sm:inline">|</span>
                    <span>{{ $location }}</span>
                </div>
                <div class="flex items-center space-x-4">
                    <button class="flex items-center space-x-2 text-sm sm:text-md text-black">
                        <img src="{{ asset('images/upload.svg') }}" alt="upload image">
                        <span class="underline">
                            {{ __('Share') }}
                        </span>
                    </button>
                    <button class="flex items-center space-x-2 text-sm sm:text-md text-black">
                        <img src="{{ asset('images/heart.svg') }}" alt="save image">
                        <span class="underline">
                            {{ __('Save') }}
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <div class="border-1 border-gray-200 rounded-3xl p-4 lg:p-8 relative ">
            <!-- Tabs -->
            <div
                class="flex items-center justify-between bg-gray-100 p-2 rounded-xl sm:w-80 transition-500 absolute top-[-35px]">
                <button
                    class="px-4 sm:px-6 py-2 sm:py-3 text-tabs font-semibold rounded-xl transition-500 cursor-pointer"
                    :class="{ 'bg-primary text-white': tab === 'experience', 'bg-transparent text-gray-800': tab !== 'experience' }"
                    @click="tab = 'experience'">
                    Experience
                </button>
                <button
                    class="px-8 sm:px-12 py-2 sm:py-3 text-tabs font-semibold rounded-xl transition-500 cursor-pointer"
                    :class="{ 'bg-primary text-white': tab === 'stay', 'bg-transparent text-gray-800': tab !== 'stay' }"
                    @click="tab = 'stay'">
                    Stay
                </button>
            </div>

            <!-- Tab Content -->
            <div x-show="tab === 'experience'" id="experience-content" class="mt-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-24">
                    <div class="col-span-7">
                        <div
                            class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 items-center justify-center gap-4 mb-4">
                            @foreach ($items as $item)
                            <div class="text-center p-2">
                                <img src="{{ $item['image'] }}" alt="{{ $item['text'] }} Image"
                                    class="mx-auto mb-2">
                                <p class="text-sm sm:text-md font-semibold text-black">{{ $item['text'] }}</p>
                            </div>
                            @endforeach
                        </div>

                        <div x-data="{ expanded: false }">
                            <p :class="expanded ? '' : 'line-clamp-5'" class="text-black  relative">
                                {{ $description }}
                            </p>

                            <!-- "See More" -->
                            <x-expand-more />

                            <h3 class="font-bold text-md sm:text-lg border-t-1 border-gray-100 pt-3 mb-6">Host
                                Instructions</h3>
                            <div class="space-y-3 sm:space-y-5">
                                @foreach ($hostInstructions as $instruction)
                                <p class="text-black">{{ $instruction }}</p>
                                @endforeach
                                <!-- "See Menu" -->
                                <x-see-menu />
                            </div>
                        </div>

                        <!-- Right Section -->
                        <div class="col-span-5 bg-white p-4 sm:p-6 mt-6 sm:mt-8">
                            <!-- Date Input -->
                            <div class="mb-6">
                                <label for="date"
                                    class="block text-md font-semibold text-black mb-2 text-start">
                                    {{ __('Date') }}
                                </label>
                                <div class="relative">
                                    <input type="text" id="date" placeholder="Select"
                                        class="w-full border border-gray-300 text-black rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-200 placeholder-black text-start ps-5 pe-12" />
                                    <span
                                        class="absolute inset-y-0 end-4 flex items-center">
                                        <img src="{{ asset('images/Calendar.svg') }}" alt="calender">
                                    </span>
                                </div>
                            </div>

                            <!-- Can't Find Suitable Date Section -->
                            <x-suitable-date />

                            <!-- Guests Select -->
                            <x-guest-select />

                            <!-- Price -->
                            <div class="text-2xl font-bold text-black mb-10">
                                <div class="flex items-center">
                                    <span class="text-start">{{ $pricePerGuest }}</span>
                                    <span class="text-md text-primary mx-1">/{{ __('guest') }}</span>
                                </div>
                            </div>

                            <!-- Book Button -->
                            <a href="/checkout"
                                class="w-full px-5 py-4 bg-primary text-white text-md rounded-lg cursor-pointer hover:text-black focus:outline-hidden transition-colors duration-200 ease-in-out">
                                {{ __('Book') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div x-show="tab === 'stay'" id="stay-content" class="mt-6">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-0 lg:gap-24">
                        <div class="col-span-7">
                            <div
                                class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-5 items-center justify-center gap-4 ">
                                @foreach ($stayItems as $item)
                                <div class="text-center p-2">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['text'] }} Image"
                                        class="mx-auto mb-2">
                                    <p class="text-sm sm:text-md font-semibold text-black">{{ $item['text'] }}</p>
                                </div>
                                @endforeach
                            </div>

                            <div x-data="{ expanded: false }">
                                <p :class="expanded ? '' : 'line-clamp-5'" class="text-black mb-4 relative ">
                                    {{ $stayDescription }}
                                </p>
                                <!-- "See More" -->
                                <x-expand-more />

                                @if (!is_null($experience['special_requests']))
                                <h3 class="font-bold text-md sm:text-lg border-t-1 border-gray-100 pt-3 mb-6">
                                    {{ __('Host Instructions') }}
                                </h3>
                                <div class="space-y-3 sm:space-y-5">
                                    {{ $experience['special_requests'] }}
                                    <!-- "See Menu" -->
                                    <x-see-menu />
                                </div>
                                @endif
                            </div>

                            <!-- Create component for this -->
                            <div class="col-span-5 bg-white p-4 sm:p-6 mt-6 sm:mt-8" x-data="{
                                init() {
                                    flatpickr(this.$refs.dateRange, {
                                        mode: 'range',
                                        dateFormat: 'Y-m-d',
                                        minDate: 'today',
                                        altInput: true,
                                        altFormat: 'F j, Y',
                                        rangeSeparator: ' to ',
                                    })
                                }
                            }">
                                <!-- Date Range Input -->
                                <div class="mb-6">
                                    <label for="dateRange"
                                        class="block text-md font-semibold text-black mb-2 text-start">
                                        {{ __('Select Stay Date') }}
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="dateRange" x-ref="dateRange" placeholder="{{ __('Select date') }}"
                                            class="w-full border border-gray-300 text-black rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-200 placeholder-black cursor-pointer text-start ps-5 pe-12" />
                                        <span
                                            class="absolute inset-y-0 end-4 flex items-center pointer-events-none">
                                            <img src="{{ asset('images/Calendar.svg') }}" alt="calendar">
                                        </span>
                                    </div>
                                </div>

                                <!-- Can't Find Suitable Date Section -->
                                <x-suitable-date />


                                <!-- Guests Select -->
                                <x-guest-select />

                                <div class="text-2xl font-bold text-black mb-10">
                                    <span>{{ $stayPricePerGuest }}</span> <span
                                        class="text-md text-primary">/ {{ __('guest') }} </span>
                                </div>
                                <a href="/checkout"
                                    class="w-full px-5 py-4 bg-primary text-white text-md rounded-lg hover:text-black cursor-pointer focus:outline-hidden transition-colors duration-200 ease-in-out">
                                    {{ __('Book') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>