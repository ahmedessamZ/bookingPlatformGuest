<!-- COMPLETELY REDESIGNED FEATURED EXPERIENCE SECTION - MASSIVE BOLD TRANSFORMATION -->
<div class="mt-24 px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48" x-data="{ filter: '{{ $selectedFilterCategories[0] ?? '' }}' }">

    <!-- MASSIVE GRADIENT HEADER -->
    <div class="relative mb-12 overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-reviews to-yellow p-10 lg:p-16 shadow-2xl">
        <div class="relative z-10 text-center">
            <div class="inline-flex items-center gap-3 bg-white/20 backdrop-blur-sm px-6 py-3 rounded-full mb-6">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-star text-primary"></i>
                </div>
                <span class="text-lg font-black text-white">{{ __('Featured') }}</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-black text-white mb-4 leading-tight">
                {{ $featuredTitle }}
            </h2>
            <p class="text-xl text-white/90 max-w-3xl mx-auto">
                {{ $featuredDescription }}
            </p>
        </div>
    </div>

    <div class="bg-white border-4 border-primary/20 py-10 px-6 sm:p-12 rounded-3xl shadow-2xl">
        <!-- MASSIVE Filter Buttons -->
        <div class="flex flex-col items-center lg:flex-row justify-center lg:justify-between mb-12">
            <div class="container flex flex-col items-center sm:flex-row lg:gap-4">
                <x-tabs-filter :selected-filter-categories="$selectedFilterCategories" />
            </div>
        </div>
            <div class="swiper">
                <div class="swiper-wrapper">
                    @foreach ($categories as $category)
                    <div x-show="filter === '{{ $category['name'] }}'" class="swiper-slide">
                        <div class="featured-swiper-container">
                            <div class="swiper-wrapper">
                                @foreach (collect($category['experiences'])->chunk(6) as $chunk)
                                <div class="swiper-slide">
                                    <!-- MASSIVE EXPERIENCE CARDS GRID -->
                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-2 gap-8">
                                        @foreach($chunk as $experience)
                                        <!-- MASSIVE Experience Card - COMPLETELY REDESIGNED -->
                                        <div class="group bg-gradient-to-br from-white to-BackgroundType rounded-3xl overflow-hidden border-3 border-primary/20 hover:border-primary shadow-card hover:shadow-hover transition-all duration-300 hover:scale-105">
                                            <div class="flex flex-col sm:flex-row h-full">
                                                <!-- Image Section - BOLD -->
                                                <div class="w-full sm:w-2/5 h-64 sm:h-auto relative overflow-hidden">
                                                    <a href="{{ $experience['url'] }}">
                                                        <img src="{{ $experience['image']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                                                            alt="Experience Image"
                                                            class="w-full h-full object-cover transition-all duration-700 group-hover:scale-110 group-hover:rotate-2" />
                                                    </a>
                                                    <!-- Gradient Overlay -->
                                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                                    <!-- MASSIVE Featured Badge -->
                                                    <div class="absolute top-4 start-4 flex items-center gap-2 bg-gradient-to-r from-primary to-reviews text-white px-4 py-2 rounded-xl shadow-2xl">
                                                        <i class="fas fa-star text-yellow text-base"></i>
                                                        <span class="font-black text-sm">{{ __('Featured') }}</span>
                                                    </div>
                                                </div>
                                                <!-- Details Section - MASSIVE -->
                                                <div class="w-full sm:w-3/5 p-6 flex flex-col justify-between">
                                                    <!-- Type Badges -->
                                                    <div class="flex flex-wrap gap-2 mb-4">
                                                        @if (isset($experience['stayType']))
                                                        <span class="inline-flex items-center gap-1 text-xs font-black px-3 py-1.5 rounded-xl bg-gradient-to-r from-green-100 to-green-200 text-green-800 border-2 border-green-300">
                                                            <i class="fas fa-bed"></i>
                                                            {{ $experience['stayType'] }}
                                                        </span>
                                                        @endif
                                                        @if (isset($experience['experienceType']))
                                                        <span class="inline-flex items-center gap-1 text-xs font-black px-3 py-1.5 rounded-xl bg-gradient-to-r from-yellow-100 to-yellow-200 text-yellow-800 border-2 border-yellow-300">
                                                            <i class="fas fa-compass"></i>
                                                            {{ $experience['experienceType'] }}
                                                        </span>
                                                        @endif
                                                    </div>

                                                    <!-- Title -->
                                                    <a href="{{ $experience['url'] }}">
                                                        <h3 class="text-lg font-black text-black line-clamp-2 mb-3 hover:text-primary transition-colors duration-300">
                                                            {{ $experience['title'] }}
                                                        </h3>
                                                    </a>

                                                    <!-- Location with Icon Box -->
                                                    <div class="flex items-center gap-2 mb-4">
                                                        <div class="w-8 h-8 bg-gradient-to-br from-primary/20 to-reviews/20 rounded-lg flex items-center justify-center">
                                                            <i class="fas fa-map-marker-alt text-primary"></i>
                                                        </div>
                                                        <p class="text-sm font-semibold text-customgray">{{ $experience['city'] }}</p>
                                                    </div>

                                                    <!-- Rating & Price - MASSIVE -->
                                                    <div class="flex justify-between items-center pt-4 border-t-2 border-bordercard">
                                                        <div class="flex items-center gap-2">
                                                            <div class="w-8 h-8 bg-gradient-to-br from-primary to-reviews rounded-lg flex items-center justify-center shadow-lg">
                                                                <i class="fas fa-star text-white text-sm"></i>
                                                            </div>
                                                            <span class="text-base font-black text-black">{{ explode(' ', $experience['rate'])[0] }}</span>
                                                            <span class="text-sm text-customgray">({{ $experience['reviews_count'] }})</span>
                                                        </div>
                                                        <div class="text-right">
                                                            <p class="text-2xl font-black bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                                                                {{ currencyConvert($experience['price']) }}
                                                            </p>
                                                            <span class="text-xs text-customgray font-semibold">/ {{ $experience['price_unit'] }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <!-- MASSIVE Search More Button -->
                <div class="flex justify-center items-center mt-8">
                    <button class="group px-10 py-5 bg-gradient-to-r from-primary to-reviews text-white rounded-2xl font-black text-lg shadow-2xl hover:shadow-hover hover:scale-105 transition-all duration-300 lg:hidden">
                        {{ __('Search More') }}
                        <i class="fas fa-arrow-right ms-3 rtl:rotate-180 text-lg group-hover:translate-x-2 transition-transform duration-300"></i>
                    </button>
                </div>

                <!-- MASSIVE Navigation Buttons -->
                <div class="flex justify-center items-center gap-6 p-6 mt-4">
                    <button id="featured-swiper-prev" class="group w-16 h-16 bg-gradient-to-br from-white to-BackgroundType rounded-2xl border-3 border-primary/30 hover:border-primary shadow-lg hover:shadow-2xl disabled:bg-gray-200 disabled:border-gray-300 disabled:cursor-not-allowed cursor-pointer transition-all duration-300 hover:scale-110">
                        <i class="fas fa-chevron-left text-primary text-xl rtl:rotate-180 group-hover:scale-125 transition-transform duration-300"></i>
                    </button>
                    <button id="featured-swiper-next" class="group w-16 h-16 bg-gradient-to-br from-white to-BackgroundType rounded-2xl border-3 border-primary/30 hover:border-primary shadow-lg hover:shadow-2xl disabled:bg-gray-200 disabled:border-gray-300 disabled:cursor-not-allowed cursor-pointer transition-all duration-300 hover:scale-110">
                        <i class="fas fa-chevron-right text-primary text-xl rtl:rotate-180 group-hover:scale-125 transition-transform duration-300"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>