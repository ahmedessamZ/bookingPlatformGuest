<section class="relative mt-20 overflow-hidden">
    <!-- DRAMATIC BACKGROUND -->
    <div class="absolute inset-0 bg-gradient-to-br from-black via-dark to-primary/20"></div>
    <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>

    <div class="relative z-10 px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48 pt-16 pb-12">

        <!-- TOP SECTION: LOGO + BIG SOCIAL -->
        <div class="flex flex-col lg:flex-row items-center justify-between pb-12 mb-12 border-b-2 border-white/20 gap-10">
            <!-- HUGE LOGO SECTION -->
            <div class="flex flex-col items-center lg:items-start gap-6">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" width="80" class="object-contain" />
                <p class="text-white/80 text-lg text-center lg:text-left max-w-md">
                    {{ __('Your gateway to unforgettable experiences and amazing stays around the world') }}
                </p>
            </div>

            <!-- BIG SOCIAL ICONS - Vertical Stack -->
            <div class="flex lg:flex-col gap-4">
                <a href="https://www.facebook.com/" target="_blank"
                    class="group p-4 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/20 text-white transition-all duration-300 hover:bg-primary hover:border-primary hover:scale-110 hover:shadow-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 20 20" fill="none">
                        <path d="M13.077 10.7339L13.4445 8.43347H11.1808V6.93821C11.1808 6.30919 11.4968 5.69455 12.5074 5.69455H13.5511V3.73561C12.9433 3.64013 12.3292 3.58847 11.7136 3.58105C9.8505 3.58105 8.63412 4.68453 8.63412 6.67941V8.43347H6.56885V10.7339H8.63412V16.298H11.1808V10.7339H13.077Z" fill="currentColor" />
                    </svg>
                </a>
                <a href="https://www.instagram.com/" target="_blank"
                    class="group p-4 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/20 text-white transition-all duration-300 hover:bg-reviews hover:border-reviews hover:scale-110 hover:shadow-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 20 20" fill="none">
                        <path d="M7.7117 9.93956C7.7117 8.66117 8.76298 7.62456 10.0601 7.62456C11.3573 7.62456 12.4092 8.66117 12.4092 9.93956C12.4092 11.218 11.3573 12.2546 10.0601 12.2546C8.76298 12.2546 7.7117 11.218 7.7117 9.93956ZM6.44187 9.93956C6.44187 11.909 8.06177 13.5055 10.0601 13.5055C12.0585 13.5055 13.6784 11.909 13.6784 9.93956C13.6784 7.97012 12.0585 6.37367 10.0601 6.37367C8.06177 6.37367 6.44187 7.97012 6.44187 9.93956ZM12.9761 6.23228C12.976 6.3971 13.0256 6.55824 13.1184 6.69532C13.2113 6.83239 13.3433 6.93926 13.4978 7.00239C13.6523 7.06552 13.8223 7.08209 13.9863 7.05C14.1503 7.01791 14.301 6.93861 14.4193 6.82211C14.5377 6.70561 14.6182 6.55716 14.6509 6.39552C14.6836 6.23388 14.667 6.06632 14.603 5.91402C14.5391 5.76173 14.4307 5.63153 14.2917 5.53991C14.1527 5.44829 13.9892 5.39935 13.822 5.39928H13.8217C13.5975 5.39939 13.3825 5.48717 13.224 5.64336C13.0654 5.79954 12.9763 6.01136 12.9761 6.23228V6.23228ZM7.21337 15.5922C6.52637 15.5613 6.15296 15.4486 5.90481 15.3533C5.57583 15.2271 5.3411 15.0767 5.0943 14.8338C4.8475 14.591 4.69474 14.3598 4.56722 14.0356C4.47049 13.7912 4.35605 13.4231 4.32482 12.746C4.29066 12.014 4.28384 11.7941 4.28384 9.93962C4.28384 8.08512 4.29123 7.86584 4.32482 7.13323C4.35611 6.45617 4.47139 6.08878 4.56722 5.84362C4.6953 5.51939 4.84784 5.28806 5.0943 5.04484C5.34076 4.80162 5.57526 4.65106 5.90481 4.5254C6.15285 4.43006 6.52637 4.31728 7.21337 4.28651C7.95613 4.25284 8.17925 4.24612 10.0601 4.24612C11.9411 4.24612 12.1644 4.25339 12.9078 4.28651C13.5948 4.31734 13.9676 4.43095 14.2163 4.5254C14.5453 4.65106 14.7801 4.80195 15.0268 5.04484C15.2736 5.28773 15.4258 5.51939 15.5539 5.84362C15.6507 6.08806 15.7651 6.45617 15.7963 7.13323C15.8305 7.86584 15.8373 8.08512 15.8373 9.93962C15.8373 11.7941 15.8305 12.0134 15.7963 12.746C15.765 13.4231 15.65 13.7911 15.5539 14.0356C15.4258 14.3598 15.2733 14.5912 15.0268 14.8338C14.7804 15.0765 14.5453 15.2271 14.2163 15.3533C13.9683 15.4486 13.5948 15.5614 12.9078 15.5922C12.165 15.6258 11.9419 15.6326 10.0601 15.6326C8.1784 15.6326 7.9559 15.6258 7.21337 15.5922V15.5922ZM7.15503 3.03717C6.40489 3.07084 5.8923 3.18806 5.44465 3.35973C4.98105 3.53701 4.58859 3.77484 4.19641 4.16073C3.80423 4.54662 3.56352 4.93401 3.38364 5.39089C3.20945 5.83234 3.09051 6.33723 3.05635 7.07651C3.02162 7.81695 3.01367 8.05367 3.01367 9.93956C3.01367 11.8255 3.02162 12.0622 3.05635 12.8026C3.09051 13.542 3.20945 14.0468 3.38364 14.4882C3.56352 14.9448 3.80429 15.3327 4.19641 15.7184C4.58853 16.1041 4.98105 16.3416 5.44465 16.5194C5.89314 16.6911 6.40489 16.8083 7.15503 16.842C7.90675 16.8756 8.14655 16.884 10.0601 16.884C11.9737 16.884 12.2139 16.8762 12.9653 16.842C13.7155 16.8083 14.2277 16.6911 14.6756 16.5194C15.139 16.3416 15.5317 16.1043 15.9239 15.7184C16.3161 15.3325 16.5563 14.9448 16.7367 14.4882C16.9108 14.0468 17.0304 13.5419 17.064 12.8026C17.0981 12.0616 17.1061 11.8255 17.1061 9.93956C17.1061 8.05367 17.0981 7.81695 17.064 7.07651C17.0298 6.33717 16.9108 5.83206 16.7367 5.39089C16.5563 4.93428 16.3154 4.54723 15.9239 4.16073C15.5323 3.77423 15.139 3.53701 14.6762 3.35973C14.2277 3.18806 13.7154 3.07028 12.9658 3.03717C12.2145 3.00351 11.9743 2.99512 10.0607 2.99512C8.14712 2.99512 7.90675 3.00295 7.15503 3.03717Z" fill="currentColor" />
                    </svg>
                </a>
                <a href="https://twitter.com/" target="_blank"
                    class="group p-4 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/20 text-white transition-all duration-300 hover:bg-white hover:text-black hover:scale-110 hover:shadow-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 20 20" fill="none">
                        <path d="M11.3214 8.93666L16.4919 3.05566H15.2667L10.7772 8.16205L7.19141 3.05566H3.05566L8.47803 10.7774L3.05566 16.9446H4.28097L9.022 11.552L12.8088 16.9446H16.9446L11.3211 8.93666H11.3214ZM9.64322 10.8455L9.09382 10.0765L4.72246 3.95821H6.60445L10.1322 8.8959L10.6816 9.66481L15.2672 16.083H13.3852L9.64322 10.8458V10.8455Z" fill="currentColor" />
                    </svg>
                </a>
                <a href="https://www.tiktok.com/" target="_blank"
                    class="group p-4 rounded-2xl bg-white/10 backdrop-blur-sm border-2 border-white/20 text-white transition-all duration-300 hover:bg-white hover:text-black hover:scale-110 hover:shadow-2xl">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-tiktok" viewBox="0 0 16 16">
                        <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z" />
                    </svg>
                </a>
            </div>
        </div>

        <!-- MAIN CONTENT: 4-COLUMN GRID -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 pb-12 mb-12 border-b-2 border-white/20"
            dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

            <!-- Column 1: Quick Links -->
            <div class="flex flex-col">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gradient-to-b from-primary to-reviews rounded-full"></div>
                    <h6 class="text-2xl font-black text-white">{{ __('Quick Links') }}</h6>
                </div>
                <ul class="flex flex-col gap-4">
                    @foreach ($quickLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}"
                            class="group flex items-center gap-3 text-base font-medium text-white/70 transition-all duration-300 hover:text-white hover:translate-x-2">
                            <i class="fas fa-chevron-right text-xs text-primary opacity-0 group-hover:opacity-100 transition-all duration-300"></i>
                            {{ $link['name'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 2: Help -->
            <div class="flex flex-col">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gradient-to-b from-reviews to-yellow rounded-full"></div>
                    <h6 class="text-2xl font-black text-white">{{ __('Help') }}</h6>
                </div>
                <ul class="flex flex-col gap-4">
                    @foreach ($helpLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}"
                            class="group flex items-center gap-3 text-base font-medium text-white/70 transition-all duration-300 hover:text-white hover:translate-x-2">
                            <i class="fas fa-chevron-right text-xs text-reviews opacity-0 group-hover:opacity-100 transition-all duration-300"></i>
                            {{ $link['name'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <!-- Column 3 & 4: HUGE Newsletter Card (spans 2 columns) -->
            <div class="md:col-span-2 flex flex-col">
                <div class="flex items-center gap-3 mb-8">
                    <div class="w-1 h-8 bg-gradient-to-b from-yellow to-green rounded-full"></div>
                    <h6 class="text-2xl font-black text-white">{{ __('Stay Connected') }}</h6>
                </div>

                <div class="bg-white/10 backdrop-blur-md border-2 border-white/20 rounded-3xl p-8 hover:bg-white/20 transition-all duration-300">
                    <p class="text-white/80 text-lg mb-6">{{ __('Subscribe to get exclusive offers and latest updates') }}</p>
                    <form action="#" class="flex flex-col gap-5">
                        <div class="relative">
                            <label class="flex items-center gap-2 mb-3 text-white text-base font-bold">
                                <i class="fas fa-envelope text-primary"></i>
                                {{ __('Email Address') }}
                            </label>
                            <input type="email" id="newsletter-email"
                                class="block w-full px-6 py-4 text-base font-medium text-black bg-white border-2 border-white/30 rounded-2xl placeholder-customgray focus:outline-none focus:border-primary focus:ring-4 focus:ring-primary/20 transition-all"
                                placeholder="{{ __('your@email.com') }}" required="">
                        </div>
                        <button type="submit"
                            class="w-full py-4 bg-gradient-to-r from-primary via-reviews to-yellow text-white text-lg font-black rounded-2xl shadow-2xl hover:shadow-hover transform hover:-translate-y-1 transition-all duration-300">
                            <i class="fas fa-paper-plane me-2"></i>
                            {{ __('Subscribe Now') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- BOTTOM COPYRIGHT -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 text-white/60 text-sm">
            <p class="flex items-center gap-2">
                <i class="far fa-copyright"></i>
                <span>{{ date('Y') }} {{ __('All rights reserved') }}</span>
            </p>
            <p class="flex items-center gap-2">
                <i class="fas fa-heart text-reviews"></i>
                <span>{{ __('Made with love for travelers worldwide') }}</span>
            </p>
        </div>
    </div>
</section>