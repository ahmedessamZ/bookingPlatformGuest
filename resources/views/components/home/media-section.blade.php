<div class="custom-media px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 pb-20">
    <div class="text-center mb-12">
        <h2 class="text-4xl font-bold text-gray-800">{{ $mediaTitle }}</h2>
        <p class="text-subtitlecolor mt-3">
            {{ $mediaDescription }}
        </p>
    </div>
    <!-- Swiper Slider -->
    <div class="relative mt-12 mb-8 border-1 border-gray-200 rounded-3xl py-8 px-2 sm:p-10">
        <div class="swiper custom-media-swiper">
            <div class="swiper-wrapper">
                @foreach ($media as $mediaItem)
                <div class="swiper-slide">
                    <div
                        class="custom-media-slide bg-[#fcf2f1] rounded-2xl border-1 border-gray-200 p-4 lg:p-8 flex justify-center items-center m-3 h-32 sm:h-40 md:h-48 lg:h-40">
                        <a href="{{ $mediaItem['url'] }}" target="_blank">
                            <img src="{{ $mediaItem['image']['path_thumbnail'] ?? asset('images/placeholder-no-bg.png') }}" alt="{{ $mediaItem['title'] }}"
                                class="h-full w-auto rounded-2xl object-contain p-2 ">
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Swiper Pagination (Dots) -->
            <div class="mediaswiper-pagination mt-8"></div>
        </div>
    </div>
    <div class="flex justify-center mt-12">
        <a href="{{ Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/media') }}"
            class="border-2 text-customgray border-borderbutton px-8 py-3 rounded-full flex items-center hover:text-semibold hover:border-gray-400 transition duration-300">
            {{ __('Show More') }}
            <img src="{{ asset('images/arrow_right.svg') }}" class="ms-2 rtl:rotate-180" alt="arrow">
        </a>
    </div>
</div>