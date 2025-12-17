@foreach ($sliders as $slider)

<section class="relative min-h-screen flex items-center mt-48 overflow-hidden">
    <!-- DRAMATIC NEW BACKGROUND -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary via-reviews to-yellow opacity-10"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%236366F1\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="relative z-10 w-full px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48">
        <!-- COMPLETELY NEW LAYOUT: Centered, Full-width -->
        <div class="max-w-7xl mx-auto" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

            <!-- BIG CENTERED CONTENT -->
            <div class="text-center mb-16">
                <span class="inline-flex items-center gap-3 bg-white px-8 py-4 rounded-full shadow-2xl mb-8 transform hover:scale-105 transition-all duration-300">
                    <span class="w-3 h-3 bg-primary rounded-full animate-pulse"></span>
                    <span class="text-lg font-bold bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                        {{ getLocalizedKey($slider, 'tag') }}
                    </span>
                </span>

                <h1 class="text-6xl lg:text-7xl font-black text-black mb-8 leading-tight">
                    {{ getLocalizedKey($slider, 'title') }}
                </h1>

                <p class="text-xl text-customgray max-w-3xl mx-auto mb-12 leading-relaxed">
                    {{ getLocalizedKey($slider, 'description') }}
                </p>

                <!-- BIG CTA BUTTONS -->
                <div class="flex flex-wrap items-center justify-center gap-6">
                    <a href="{{ LaravelLocalization::localizeUrl('/experience?type=1') }}"
                       class="px-10 py-5 bg-gradient-to-r from-primary to-reviews text-white rounded-2xl font-bold text-lg shadow-2xl hover:shadow-hover transform hover:-translate-y-1 transition-all duration-300">
                        Explore Now
                    </a>
                    <a href="{{ LaravelLocalization::localizeUrl('/stay?type=2') }}"
                       class="px-10 py-5 bg-white text-primary border-2 border-primary rounded-2xl font-bold text-lg shadow-lg hover:bg-primary hover:text-white transform hover:-translate-y-1 transition-all duration-300">
                        Book a Stay
                    </a>
                </div>
            </div>

            <!-- MASSIVE SWIPER SLIDER - OPTIMIZED & REDESIGNED -->
            <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white/50">
                <div class="hero-slider-wrapper">
                    <div class="swiper-container hero-swiper h-[400px] lg:h-[600px]">
                        <div class="swiper-wrapper">
                            @foreach ($slider->getMedia('images') as $index => $sliderImage)
                            <div class="swiper-slide">
                                <div class="relative h-full group">
                                    <!-- Optimized lazy loading with placeholder -->
                                    <img src="{{ $index === 0 ? ($sliderImage->getUrl() ?? asset('images/placeholder.png')) : asset('images/placeholder.png') }}"
                                         data-src="{{ $sliderImage->getUrl() ?? asset('images/placeholder.png') }}"
                                         alt="{{ getLocalizedKey($slider, 'title') }}"
                                         onerror="this.onerror=null; this.src='{{ asset('images/placeholder.png') }}';"
                                         class="{{ $index === 0 ? '' : 'swiper-lazy' }} w-full h-full object-cover transform transition-transform duration-700 group-hover:scale-105">
                                    <!-- Lazy loading preloader -->
                                    @if($index !== 0)
                                    <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                                    @endif
                                    <!-- Gradient Overlay -->
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-60 group-hover:opacity-40 transition-opacity duration-300"></div>
                                    <!-- Slide Number Badge -->
                                    <div class="absolute top-6 right-6 bg-gradient-to-br from-primary to-reviews text-white px-6 py-3 rounded-2xl font-black text-lg shadow-2xl">
                                        {{ $index + 1 }} / {{ count($slider->getMedia('images')) }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <!-- Navigation Buttons - MASSIVE -->
                        <div class="swiper-button-next !w-16 !h-16 !bg-white !rounded-2xl !shadow-2xl hover:!bg-gradient-to-br hover:!from-primary hover:!to-reviews !transition-all !duration-300 after:!text-2xl after:!font-black after:!text-primary hover:after:!text-white"></div>
                        <div class="swiper-button-prev !w-16 !h-16 !bg-white !rounded-2xl !shadow-2xl hover:!bg-gradient-to-br hover:!from-primary hover:!to-reviews !transition-all !duration-300 after:!text-2xl after:!font-black after:!text-primary hover:after:!text-white"></div>
                        <!-- Pagination - MASSIVE -->
                        <div class="swiper-pagination !bottom-8"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const heroSwiper = new Swiper('.hero-swiper', {
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        speed: 800,
        lazy: {
            loadPrevNext: true,
            loadPrevNextAmount: 2,
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
            dynamicBullets: true,
            renderBullet: function (index, className) {
                return '<span class="' + className + ' !w-4 !h-4 !bg-white !opacity-60 hover:!opacity-100 !mx-1"></span>';
            },
        },
    });
});
</script>

        <!-- <div
            class="overflow-hidden rounded-2xl relative top-0 h-48 sm:h-64 md:h-72 lg:h-96 border-2 border-yellow group">
            <img src="" alt="Travel Image 1"
                class="w-full h-full object-cover transform transition-transform duration-700 ease group-hover:scale-125 group-hover:translate-y-2 group-hover:opacity-90">
        </div>
        <div
            class="overflow-hidden rounded-2xl relative top-8 h-48 sm:h-64 md:h-72 lg:h-96 border-2 border-yellow group">
            <img src="" alt="Travel Image 2"
                class="w-full h-full object-cover transform transition-transform duration-700 ease group-hover:scale-125 group-hover:translate-y-1 group-hover:opacity-90">
        </div>
        <div
            class="overflow-hidden rounded-2xl relative top-16 h-48 sm:h-64 md:h-72 lg:h-96 border-2 border-yellow group">
            <img src="" alt="Travel Image 3"
                class="w-full h-full object-cover transform transition-transform duration-700 ease group-hover:scale-125 group-hover:translate-y-1 group-hover:opacity-90">
        </div> -->
    </div>
</section>
@endforeach