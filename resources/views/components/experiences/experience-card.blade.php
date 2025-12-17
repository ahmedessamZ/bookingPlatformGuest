<div class="relative group">
    <!-- COMPLETELY NEW CARD DESIGN: Vertical Card -->
    <div class="bg-white rounded-3xl overflow-hidden shadow-card hover:shadow-hover transition-all duration-300 flex flex-col border-2 border-transparent hover:border-primary">

        <!-- TOP: Image Section -->
        <div class="relative w-full overflow-hidden">
            <div class="PopularSliderWrapper h-full min-h-[250px] md:min-h-[300px]">
                <div class="PopularSlider swiper-container h-full">
                    <div class="swiper-wrapper">
                        @if(isset($experience['images']) && is_array($experience['images']) && count($experience['images']) > 0)
                            @foreach($experience['images'] as $image)
                                <div class="swiper-slide overflow-hidden relative h-full">
                                    <a href="{{ $experience['url'] }}">
                                        <img src="{{ $image['path'] ?? asset('images/placeholder.png') }}"
                                            alt="Experience Image"
                                            class="w-full h-full object-cover popularswiper-img transition duration-700 ease group-hover:scale-110" />
                                        <!-- Gradient Overlay -->
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                    </a>
                                </div>
                            @endforeach
                        @else
                            <div class="swiper-slide overflow-hidden relative h-full">
                                <a href="{{ $experience['url'] }}">
                                    <img src="{{ $experience['image']['path'] ?? asset('images/placeholder.png') }}"
                                        alt="Experience Image"
                                        class="w-full h-full object-cover popularswiper-img transition duration-700 ease group-hover:scale-110" />
                                    <!-- Gradient Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Category Badge on Image -->
                    <div class="absolute top-4 left-4 z-20">
                        <span class="px-4 py-2 bg-white/95 backdrop-blur-sm rounded-full text-xs font-bold text-primary uppercase tracking-wider shadow-lg">
                            {{ App\Enum\ExperienceType::tryFrom($experience['type'])->getLabel() }}
                        </span>
                    </div>

                    <!-- Swiper Pagination -->
                    <div class="popularswiper-pagination absolute bottom-4 left-0 right-0 flex justify-center gap-2 z-20"></div>

                    <!-- Navigation Arrows -->
                    <div class="absolute top-1/2 left-2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 cursor-pointer bg-white/90 hover:bg-white p-3 rounded-full popular-prev-arrow z-10 shadow-xl">
                        <i class="fas fa-chevron-left text-primary"></i>
                    </div>
                    <div class="absolute top-1/2 right-2 transform -translate-y-1/2 opacity-0 group-hover:opacity-100 transition-all duration-300 cursor-pointer bg-white/90 hover:bg-white p-3 rounded-full popular-next-arrow z-10 shadow-xl">
                        <i class="fas fa-chevron-right text-primary"></i>
                    </div>
                </div>
            </div>

            <!-- Favorite Heart - Different Position -->
            <button class="absolute top-4 right-4 z-20 w-12 h-12 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-lg hover:scale-110 transition-transform duration-200">
                <i class="far fa-heart text-reviews text-lg"></i>
            </button>
        </div>

        <!-- BOTTOM: Content Section -->
        <div class="w-full p-6 flex flex-col justify-between bg-gradient-to-br from-white to-BackgroundType">
            <div>
                <a href="{{ $experience['url'] }}">
                    <h3 class="text-xl font-black text-black line-clamp-2 mb-4 hover:text-primary transition-colors duration-200 leading-tight">
                        {{ $experience['title'] }}
                    </h3>
                </a>

                <div class="flex items-center gap-2 mb-6">
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white rounded-full shadow-sm">
                        <i class="fas fa-map-marker-alt text-primary"></i>
                        <span class="text-sm font-medium text-customgray">{{ $experience['city'] ?? 'location' }}</span>
                    </div>

                    @if ($experience['rate'] > 3)
                    <div class="flex items-center gap-2 px-3 py-1.5 bg-white rounded-full shadow-sm">
                        <i class="fas fa-star text-yellow"></i>
                        <span class="text-sm font-bold text-black">{{ $experience['rate'] }}</span>
                        <span class="text-xs text-subtitlecolor">({{ $experience['reviews_count'] }})</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Price Section - Bigger & Bolder -->
            <div class="flex items-end justify-between border-t-2 border-bordercard pt-4">
                <div>
                    <p class="text-xs text-subtitlecolor uppercase tracking-wide mb-1">Starting from</p>
                    <p class="text-3xl font-black text-primary">
                        {{ currencyConvert($experience['price']) }}
                        <span class="text-sm font-medium text-customgray">/ {{ $experience['price_unit'] }}</span>
                    </p>
                </div>

                <a href="{{ $experience['url'] }}" class="px-6 py-3 bg-gradient-to-r from-primary to-reviews text-white rounded-full font-bold shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-300">
                    Book Now
                </a>
            </div>
        </div>
    </div>
</div>