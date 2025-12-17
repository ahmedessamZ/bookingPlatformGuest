<!-- COMPLETELY REDESIGNED TESTIMONIALS SECTION - MASSIVE BOLD TRANSFORMATION -->
<div class="pt-16 pb-12 px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48">

    <!-- MASSIVE GRADIENT HEADER -->
    <div class="relative mb-16 overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-reviews to-yellow p-10 lg:p-16 shadow-2xl">
        <div class="relative z-10 text-center">
            <div class="inline-flex items-center gap-3 bg-white/20 backdrop-blur-sm px-6 py-3 rounded-full mb-6">
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center shadow-lg">
                    <i class="fas fa-quote-left text-primary"></i>
                </div>
                <span class="text-lg font-black text-white">{{ __('Testimonials') }}</span>
            </div>
            <h2 class="text-4xl lg:text-5xl font-black text-white mb-4 leading-tight">
                {{ $testimonialsTitle }}
            </h2>
            <p class="text-xl text-white/90 max-w-3xl mx-auto">
                {{ $testimonialsDescription }}
            </p>
        </div>
    </div>

    <div class="relative mx-auto bg-gradient-to-br from-white to-BackgroundType py-12 px-6 sm:p-16 rounded-3xl shadow-2xl border-4 border-primary/20">
        <!-- MASSIVE TESTIMONIAL SLIDER -->
        <section id="testimonialscarousel" class="swiper">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $testimonial)
                <div class="swiper-slide h-full">
                    <figure class="h-full">
                        <!-- MASSIVE TESTIMONIAL CARD - COMPLETELY REDESIGNED -->
                        <div class="mx-auto bg-white py-10 sm:py-12 px-6 sm:px-10 relative rounded-3xl shadow-2xl border-3 border-primary/20 hover:border-primary transition-all duration-300 hover:scale-102">
                            <div class="h-full flex flex-col">
                                <!-- MASSIVE Quote Icon -->
                                <div class="absolute -top-8 left-1/2 transform -translate-x-1/2">
                                    <div class="w-16 h-16 bg-gradient-to-br from-primary to-reviews rounded-2xl flex items-center justify-center shadow-2xl rotate-12">
                                        <i class="fas fa-quote-left text-white text-3xl"></i>
                                    </div>
                                </div>

                                <!-- Header Section - MASSIVE -->
                                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start mb-8 mt-4">
                                    <div class="flex items-start mb-6 lg:mb-0">
                                        <div class="flex items-center gap-5">
                                            <!-- MASSIVE Avatar with gradient border -->
                                            <div class="flex-shrink-0 relative">
                                                <div class="absolute inset-0 bg-gradient-to-br from-primary to-reviews rounded-full blur-md opacity-50"></div>
                                                <div class="relative h-20 w-20 sm:h-24 sm:w-24 p-1 bg-gradient-to-br from-primary to-reviews rounded-full">
                                                    <img src="{{ $testimonial['image']['path_thumbnail'] ?? asset('images/placeholder.png')}}"
                                                        alt="{{ $testimonial['name'] }}"
                                                        class="rounded-full object-cover h-full w-full border-4 border-white" />
                                                </div>
                                            </div>
                                            <div>
                                                <p class="text-xl sm:text-2xl font-black text-black mb-1">
                                                    {{ $testimonial['name'] }}
                                                </p>
                                                <p class="text-base sm:text-lg text-customgray font-semibold">
                                                    {{ $testimonial['role'] }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Right side: Rating and Date - MASSIVE -->
                                    <div class="flex items-start gap-4">
                                        <div class="text-start bg-gradient-to-br from-yellow/10 to-yellow/5 px-5 py-4 rounded-2xl border-2 border-yellow/30">
                                            <div class="flex items-center gap-2 mb-2">
                                                <div class="flex gap-1">
                                                    @for($i = 1; $i <= 5; $i++)
                                                        <i class="fas fa-star text-yellow text-lg"></i>
                                                    @endfor
                                                </div>
                                                <p class="text-black text-base font-black">
                                                    {{ $testimonial['rating'] }}
                                                </p>
                                            </div>
                                            <p class="text-customgray text-sm font-semibold flex items-center gap-2">
                                                <i class="fas fa-calendar-alt text-primary"></i>
                                                {{ $testimonial['date'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Testimonial Content - MASSIVE -->
                                <div class="flex-1 mb-8 bg-BackgroundType p-6 rounded-2xl border-2 border-bordercard">
                                    @foreach ($testimonial['testimonial'] as $paragraph)
                                    <p class="text-base sm:text-lg text-customgray mb-4 text-start leading-relaxed font-medium">
                                        {{ $paragraph }}
                                    </p>
                                    @endforeach
                                </div>

                                <!-- MASSIVE Navigation Arrows -->
                                <div class="flex justify-center items-center gap-6">
                                    <button class="testimonials-prevArrow group w-14 h-14 bg-gradient-to-br from-white to-BackgroundType rounded-2xl border-3 border-primary/30 hover:border-primary shadow-lg hover:shadow-2xl cursor-pointer transition-all duration-300 hover:scale-110 flex items-center justify-center">
                                        <i class="fas fa-chevron-left text-primary text-xl rtl:rotate-180 group-hover:scale-125 transition-transform duration-300"></i>
                                    </button>
                                    <button class="testimonials-nextArrow group w-14 h-14 bg-gradient-to-br from-white to-BackgroundType rounded-2xl border-3 border-primary/30 hover:border-primary shadow-lg hover:shadow-2xl cursor-pointer transition-all duration-300 hover:scale-110 flex items-center justify-center">
                                        <i class="fas fa-chevron-right text-primary text-xl rtl:rotate-180 group-hover:scale-125 transition-transform duration-300"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </figure>
                </div>
                @endforeach
            </div>
            <!-- MASSIVE Pagination -->
            <div class="testimonialswiper-pagination mt-8"></div>
        </section>
    </div>
</div>