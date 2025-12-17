<!-- COMPLETELY REDESIGNED MOBILE SECTION - MASSIVE BOLD TRANSFORMATION -->
<section class="relative py-20 lg:py-32 px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48 mt-24 overflow-hidden"
    dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

    <!-- DRAMATIC GRADIENT BACKGROUND -->
    <div class="absolute inset-0 bg-gradient-to-br from-primary/5 via-reviews/5 to-yellow/5"></div>
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%236366F1\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <!-- MASSIVE CARD CONTAINER -->
    <div class="relative z-10 bg-white rounded-3xl shadow-2xl border-4 border-primary/20 overflow-hidden">
        <div class="flex flex-col lg:flex-row items-center">

            <!-- LEFT: Content Section - COMPLETELY NEW -->
            <div class="w-full lg:w-1/2 p-12 lg:p-16">
                <!-- MASSIVE Badge -->
                <div class="inline-flex items-center gap-3 bg-gradient-to-r from-primary/10 to-reviews/10 px-6 py-3 rounded-full border-2 border-primary/30 mb-8">
                    <div class="w-8 h-8 bg-gradient-to-br from-primary to-reviews rounded-full flex items-center justify-center shadow-lg">
                        <i class="fas fa-mobile-alt text-white"></i>
                    </div>
                    <span class="text-lg font-black bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                        {{ __('Mobile App') }}
                    </span>
                </div>

                <!-- MASSIVE Heading -->
                <h2 class="text-4xl lg:text-5xl font-black text-black mb-6 leading-tight">
                    {{ $mobileTitle }}
                </h2>

                <!-- HUGE Description with "Easy" keyword -->
                <p class="text-xl text-customgray mb-8 leading-relaxed">
                    {{ $mobileDescription }}
                </p>

                <!-- MASSIVE Features Grid -->
                <div class="grid grid-cols-1 gap-4 mb-10">
                    <div class="flex items-center gap-4 bg-BackgroundType p-5 rounded-2xl border-2 border-transparent hover:border-primary transition-all duration-300">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <span class="text-lg font-bold text-black">Easy Booking</span>
                    </div>
                    <div class="flex items-center gap-4 bg-BackgroundType p-5 rounded-2xl border-2 border-transparent hover:border-primary transition-all duration-300">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <span class="text-lg font-bold text-black">Easy Payment</span>
                    </div>
                    <div class="flex items-center gap-4 bg-BackgroundType p-5 rounded-2xl border-2 border-transparent hover:border-primary transition-all duration-300">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <span class="text-lg font-bold text-black">Easy Management</span>
                    </div>
                </div>

                <!-- MASSIVE Download Buttons -->
                <div class="flex flex-col sm:flex-row gap-5">
                    <!-- App Store Button - REDESIGNED -->
                    <a href="#" class="group flex items-center gap-4 px-8 py-5 bg-gradient-to-r from-gray-900 to-gray-800 text-white rounded-2xl shadow-2xl hover:shadow-hover hover:scale-105 transition-all duration-300 border-2 border-gray-700">
                        <div class="w-14 h-14 bg-white/10 rounded-xl flex items-center justify-center">
                            <i class="fab fa-apple text-4xl"></i>
                        </div>
                        <div class="flex flex-col items-start">
                            <span class="text-xs text-gray-400 font-medium">{{ __('Download on the') }}</span>
                            <span class="text-xl font-black">{{ __('App Store') }}</span>
                        </div>
                    </a>

                    <!-- Google Play Button - REDESIGNED -->
                    <a href="#" class="group flex items-center gap-4 px-8 py-5 bg-gradient-to-r from-gray-900 to-gray-800 text-white rounded-2xl shadow-2xl hover:shadow-hover hover:scale-105 transition-all duration-300 border-2 border-gray-700">
                        <div class="w-14 h-14 bg-white/10 rounded-xl flex items-center justify-center">
                            <i class="fab fa-google-play text-4xl"></i>
                        </div>
                        <div class="flex flex-col items-start">
                            <span class="text-xs text-gray-400 font-medium">{{ __('Download on the') }}</span>
                            <span class="text-xl font-black">{{ __('Play Store') }}</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- RIGHT: Mobile Image Section - COMPLETELY NEW -->
            <div class="w-full lg:w-1/2 relative p-12 lg:p-16 bg-gradient-to-br from-primary/5 to-reviews/5">
                <div class="relative mx-auto max-w-md">
                    <!-- Floating gradient circles background -->
                    <div class="absolute top-10 left-10 w-32 h-32 bg-gradient-to-br from-primary to-reviews rounded-full blur-3xl opacity-40 animate-pulse"></div>
                    <div class="absolute bottom-10 right-10 w-40 h-40 bg-gradient-to-br from-reviews to-yellow rounded-full blur-3xl opacity-40 animate-pulse" style="animation-delay: 1s;"></div>

                    <!-- Mobile Image with gradient border -->
                    <div class="relative z-10 rounded-[3rem] overflow-hidden border-8 border-white shadow-2xl hover:scale-105 transition-all duration-500">
                        <img src="images/mobile.png" alt="Mobile App Screenshot"
                            class="w-full h-auto object-cover">
                    </div>

                    <!-- Floating badges -->
                    <div class="absolute -top-6 -right-6 bg-gradient-to-br from-primary to-reviews text-white px-6 py-3 rounded-2xl font-black text-lg shadow-2xl transform rotate-12 hover:rotate-0 transition-all duration-300">
                        Easy!
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-gradient-to-br from-yellow to-reviews text-white px-6 py-3 rounded-2xl font-black shadow-2xl transform -rotate-12 hover:rotate-0 transition-all duration-300">
                        <i class="fas fa-star"></i> 4.8
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>