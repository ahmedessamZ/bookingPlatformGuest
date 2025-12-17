<div class="px-8 sm:px-8 md:px-12 lg:px-24 xl:px-24 {{ $topPadding ? 'pt-24' : '' }}">
    <div x-data="{ tab: '{{ $defaultTab ?? 'experience' }}' }" class="{{ $padding ? 'py-14' : '' }}">

        <!-- COMPLETELY NEW LAYOUT: Card-Based Grid System -->
        <div class="relative">
            <!-- Background Decoration -->
            <div class="absolute inset-0 bg-gradient-to-br from-primary/5 to-reviews/5 rounded-3xl -z-10"></div>

            <div class="bg-white rounded-3xl shadow-hover border-2 border-primary/20 p-8 lg:p-12">

                <!-- BIG HEADING -->
                <div class="text-center mb-10">
                    <h2 class="text-4xl lg:text-5xl font-black text-black mb-4">
                        {{ __('Find Your Perfect') }}
                        <span class="bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                            {{ __('Adventure') }}
                        </span>
                    </h2>
                    <p class="text-lg text-customgray">{{ __('Search from thousands of experiences and stays') }}</p>
                </div>

                <!-- TABS - Completely Different Style -->
                @if ($showTabs)
                <div class="flex justify-center mb-10">
                    <div class="inline-flex bg-BackgroundType p-2 rounded-2xl shadow-inner gap-3">
                        <!-- Experience Tab -->
                        <button
                            class="px-10 py-4 text-lg cursor-pointer font-black rounded-xl transition-all duration-300 transform hover:scale-105 min-w-[200px]"
                            :class="{
                                'bg-gradient-to-r from-primary to-reviews text-white shadow-xl scale-105': tab === 'experience',
                                'bg-white text-customgray hover:bg-white/80 shadow-md': tab !== 'experience'
                            }"
                            @click="tab = 'experience'">
                            <i class="fas fa-compass me-2"></i>
                            {{ __('Experience') }}
                        </button>

                        <!-- Stay Tab -->
                        <button
                            class="px-10 py-4 text-lg cursor-pointer font-black rounded-xl transition-all duration-300 transform hover:scale-105 min-w-[200px]"
                            :class="{
                                'bg-gradient-to-r from-primary to-reviews text-white shadow-xl scale-105': tab === 'stay',
                                'bg-white text-customgray hover:bg-white/80 shadow-md': tab !== 'stay'
                            }"
                            @click="tab = 'stay'">
                            <i class="fas fa-hotel me-2"></i>
                            {{ __('Stay') }}
                        </button>
                    </div>
                </div>
                @endif

                <!-- Experience Form - GRID LAYOUT -->
                <form action="{{ route('experience') }}" method="GET">
                    <input type="hidden" name="type" value="1">
                    <div x-show="tab === 'experience'">

                        <!-- 2x2 GRID on desktop, stack on mobile -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                            <!-- Search Field - BIG CARD -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-search text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Search Destination') }}</span>
                                </label>
                                <input name="search"
                                    x-bind:disabled="tab !== 'experience'"
                                    type="text"
                                    placeholder="{{ __('Where do you want to explore?') }}"
                                    value="{{ old('search', request()->query('search')) }}"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium" />
                            </div>

                            <!-- City Selector - BIG CARD -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-city text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Select City') }}</span>
                                </label>
                                <select name="city_id"
                                    x-bind:disabled="tab !== 'experience'"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium">
                                    <option value="{{null}}">{{ __('Any City') }}</option>
                                    @foreach ($citiesWithExperiences ?? [] as $city)
                                    <option value="{{ $city['id'] }}" {{ old('city_id', request()->query('city_id')) == $city['id'] ? 'selected' : '' }}>
                                        {{ $city['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Category Selector - BIG CARD -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-th-large text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Category') }}</span>
                                </label>
                                <select name="category_id"
                                    x-bind:disabled="tab !== 'experience'"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium">
                                    <option value="{{null}}">{{ __('All Categories') }}</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}" {{ old('category_id', request()->query('category_id')) == $category['id'] ? 'selected' : '' }}>
                                        {{ $category['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- People Input - BIG CARD -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-users text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Number of Guests') }}</span>
                                </label>
                                <input x-bind:disabled="tab !== 'experience'"
                                    name="number_guests"
                                    type="number"
                                    placeholder="{{ __('How many people?') }}"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium"
                                    value="{{ old('number_guests', request()->query('number_guests')) }}" />
                            </div>
                        </div>

                        <!-- MASSIVE Search Button -->
                        <button type="submit" class="w-full py-6 bg-gradient-to-r from-primary via-reviews to-yellow text-white text-xl font-black rounded-2xl shadow-2xl hover:shadow-hover transform hover:-translate-y-1 transition-all duration-300">
                            <i class="fas fa-search me-3"></i>
                            {{ __('Search Experiences') }}
                        </button>
                    </div>
                </form>

                <!-- Stay Form - GRID LAYOUT -->
                <form action="{{ route('stay') }}" method="GET">
                    <input type="hidden" name="type" value="2">
                    <div x-show="tab === 'stay'">

                        <!-- 2x2 GRID on desktop -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">

                            <!-- Search Field -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-search text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Search Destination') }}</span>
                                </label>
                                <input name="search"
                                    x-bind:disabled="tab !== 'stay'"
                                    type="text"
                                    placeholder="{{ __('Where do you want to stay?') }}"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium"
                                    value="{{ old('search', request()->query('search')) }}" />
                            </div>

                            <!-- City Selector -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-city text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Select City') }}</span>
                                </label>
                                <select name="city_id"
                                    x-bind:disabled="tab !== 'stay'"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium">
                                    <option value="{{null}}">{{ __('Any City') }}</option>
                                    @foreach ($citiesWithStays ?? [] as $city)
                                    <option value="{{ $city['id'] }}" {{ old('city_id', request()->query('city_id')) == $city['id'] ? 'selected' : '' }}>
                                        {{ $city['name'] }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Date Picker -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-calendar-alt text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Check-in & Check-out') }}</span>
                                </label>
                                <input id="end-date"
                                    x-bind:disabled="tab !== 'stay'"
                                    type="text"
                                    name="date"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium"
                                    placeholder="{{ __('Select your dates') }}"
                                    value="{{ old('date', request()->query('date')) }}" />
                            </div>

                            <!-- People Input -->
                            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                                <label class="flex items-center gap-3 mb-3">
                                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                        <i class="fas fa-users text-white text-lg"></i>
                                    </div>
                                    <span class="text-lg font-black text-black">{{ __('Number of Guests') }}</span>
                                </label>
                                <input name="number_guests"
                                    x-bind:disabled="tab !== 'stay'"
                                    type="number"
                                    placeholder="{{ __('How many people?') }}"
                                    class="w-full px-4 py-3 bg-white border-2 border-bordercard rounded-xl focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-base font-medium"
                                    value="{{ old('number_guests', request()->query('number_guests')) }}" />
                            </div>
                        </div>

                        <!-- MASSIVE Search Button -->
                        <button type="submit" class="w-full py-6 bg-gradient-to-r from-primary via-reviews to-yellow text-white text-xl font-black rounded-2xl shadow-2xl hover:shadow-hover transform hover:-translate-y-1 transition-all duration-300">
                            <i class="fas fa-search me-3"></i>
                            {{ __('Search Stays') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
