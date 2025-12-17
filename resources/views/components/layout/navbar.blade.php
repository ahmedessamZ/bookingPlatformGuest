<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="navbar">
    <!-- COMPLETELY NEW LAYOUT: Two-tier navbar -->
    <div class="bg-gradient-to-r from-primary via-reviews to-primary py-2">
        <div class="px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48 flex items-center justify-between text-white text-sm">
            <div class="flex items-center gap-6">
                <span class="flex items-center gap-2">
                    <i class="fas fa-phone-alt"></i>
                    <span>+1 234 567 890</span>
                </span>
                <span class="hidden md:flex items-center gap-2">
                    <i class="fas fa-envelope"></i>
                    <span>info@booking.com</span>
                </span>
            </div>
            <div class="flex items-center gap-4">
                <!-- Language and Currency in top bar -->
                <div class="relative" id="lang-currency-dropdown">
                    <button id="dropdown-toggle" class="px-3 py-1 flex items-center gap-2 bg-white/20 hover:bg-white/30 rounded-lg transition-all">
                        <span id="selected-display" class="text-xs font-medium cursor-pointer">
                            {{ Str::upper(LaravelLocalization::getCurrentLocale()) }}/{{ session()->get('currency') }}
                        </span>
                        <i class="fas fa-chevron-down text-xs transition-transform duration-300" id="dropdown-arrow"></i>
                    </button>

                    <!-- Language and Currency Dropdown Menu -->
                    <div id="dropdown-menu"
                        class="hidden absolute end-0 mt-3 bg-white shadow-2xl border border-bordercard rounded-2xl p-6 w-88 z-[60]">
                        <div class="flex gap-6">
                            <!-- Currency Section -->
                            <div class="flex-1 pe-4 border-e border-bordercard">
                                <h3 class="text-md font-bold mb-4 text-black"> {{ __('Select Currency') }}</h3>
                                <div class="flex flex-col space-y-2">
                                    @foreach ($currencies as $currency)
                                    <a rel="alternate" href="{{ route('currency.switch', $currency['code']) }}">
                                        <label
                                            class="flex items-center p-3 border border-bordercard rounded-xl cursor-pointer hover:bg-BackgroundType hover:border-primary transition-all duration-200
                                                @if ($currency['code'] == session()->get('currency')) bg-primary/10 border-primary @endif">
                                            <span class="text-md text-black font-medium">{{ __($currency['name']) }}</span>
                                        </label>
                                    </a>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Language Section -->
                            <div class="flex-1 ps-4">
                                <h3 class="text-md font-bold mb-4 text-black">{{ __('Select Language') }}</h3>
                                <div class="flex flex-col space-y-2">
                                    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                                        @if($localeCode !== 'zh')
                                            <a rel="alternate" hreflang="{{ $localeCode }}"
                                                href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                                <label
                                                    class="flex items-center p-3 border border-bordercard rounded-xl cursor-pointer hover:bg-BackgroundType hover:border-primary transition-all duration-200
                                                        @if ($localeCode == app()->getLocale()) bg-primary/10 border-primary @endif">
                                                    <span class="text-md text-black font-medium">{{ $properties['native'] }}</span>
                                                </label>
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN NAV: Centered logo, split navigation -->
    <div class="bg-white shadow-lg px-8 sm:px-8 md:px-12 xl:px-24 2xl:px-48 py-4">
        <div class="flex items-center justify-between">
            <!-- LEFT NAVIGATION -->
            <div class="hidden lg:flex items-center gap-8">
                <a href="{{ LaravelLocalization::localizeUrl('/') }}"
                    class="px-4 py-2 text-black hover:text-white hover:bg-primary rounded-full transition-all duration-300 font-semibold {{ request()->is('home') || request()->is('/') ? 'bg-primary text-white' : '' }}">
                    {{ __('Home') }}
                </a>
                <a href="{{ LaravelLocalization::localizeUrl('/experience?type=1') }}"
                    class="px-4 py-2 text-black hover:text-white hover:bg-primary rounded-full transition-all duration-300 font-semibold {{ request()->is('experiences') ? 'bg-primary text-white' : '' }}">
                    {{ __('Experiences') }}
                </a>
                <a href="{{ LaravelLocalization::localizeUrl('/stay?type=2') }}"
                    class="px-4 py-2 text-black hover:text-white hover:bg-primary rounded-full transition-all duration-300 font-semibold {{ request()->is('stay') ? 'bg-primary text-white' : '' }}">
                    {{ __('Stay') }}
                </a>
            </div>

            <!-- CENTERED LOGO -->
            <div class="flex-shrink-0">
                <a href="/" class="block">
                    <img src="/images/logo-icon.png" alt="Logo" class="h-16 w-auto">
                </a>
            </div>

            <!-- RIGHT NAVIGATION -->
            <div class="hidden lg:flex items-center gap-4">
                <a href="{{ LaravelLocalization::localizeUrl('/media') }}"
                    class="px-4 py-2 text-black hover:text-white hover:bg-primary rounded-full transition-all duration-300 font-semibold {{ request()->is('media') ? 'bg-primary text-white' : '' }}">
                    {{ __('Media') }}
                </a>
                <a href="{{ LaravelLocalization::localizeUrl('/blog') }}"
                    class="px-4 py-2 text-black hover:text-white hover:bg-primary rounded-full transition-all duration-300 font-semibold {{ request()->is('blog') ? 'bg-primary text-white' : '' }}">
                    {{ __('Blog') }}
                </a>
                <a href="{{ LaravelLocalization::localizeUrl('/b2b') }}"
                    class="px-4 py-2 text-black hover:text-white hover:bg-primary rounded-full transition-all duration-300 font-semibold {{ request()->is('b2b') ? 'bg-primary text-white' : '' }}">
                    {{ __('B2b') }}
                </a>

                <!-- Hosts Link -->
                <a href="{{ env('HOST_WEBSITE', request()->url()) }}" target="_blank"
                    class="flex items-center text-primary hover:text-white bg-white hover:bg-primary border-2 border-primary rounded-xl px-4 py-2 font-medium transition-all duration-300 shadow-sm hover:shadow-lg">
                    {{ __('Hosts') }}
                </a>

                <!-- User Icon and Dropdown - MASSIVE GRADIENT DESIGN -->
                <div class="relative">
            <button id="user-btn" class="group p-3 flex items-center gap-2 cursor-pointer bg-gradient-to-br from-primary/10 via-reviews/10 to-yellow/10 hover:from-primary hover:via-reviews hover:to-yellow rounded-2xl transition-all duration-300 border-2 border-primary/30 hover:border-primary shadow-md hover:shadow-xl hover:scale-105">
                <!-- Gradient Icon Box -->
                <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg group-hover:shadow-2xl transition-all duration-300">
                    <i class="fas fa-user text-white text-lg"></i>
                </div>
                <!-- Menu Icon -->
                <div class="flex flex-col gap-1">
                    <div class="w-5 h-0.5 bg-primary group-hover:bg-white transition-all duration-300 rounded-full"></div>
                    <div class="w-5 h-0.5 bg-primary group-hover:bg-white transition-all duration-300 rounded-full"></div>
                    <div class="w-5 h-0.5 bg-primary group-hover:bg-white transition-all duration-300 rounded-full"></div>
                </div>
            </button>
            <!-- User Dropdown Menu -->
            <div id="user-menu"
                class="hidden absolute end-0 lg:end-4 mt-4 bg-white shadow-hover border border-bordercard rounded-2xl py-3 w-72 z-50">
                <div class="px-5 py-3 border-b border-bordercard">
                    @if (authUser())
                    <p class="text-md font-bold text-black my-1">
                        {{ authUser()->first_name ? authUser()->full_name : 'Complete Profile' }}
                    </p>
                    <p class="text-sm text-subtitlecolor">
                        {{ authUser()->email }}
                    </p>
                    @else
                    <p class="text-md text-subtitlecolor font-medium">
                        {{ __('Login to view') }}
                    </p>
                    @endif
                </div>
                @if (authUser())
                <a href="{{ LaravelLocalization::localizeUrl('/profile') }}" target="_blank"
                    class="flex items-center px-5 py-3 text-black text-dropdown font-semibold hover:bg-BackgroundType hover:text-primary transition-all duration-200 mx-2 my-1 rounded-xl">
                    <img src="{{ asset('images/manage1.svg') }}" alt="Manage Profile" class="h-5 w-5 mr-3">
                    {{ __('My Profile') }}
                </a>
                @endif
                <!-- <a href="#"
                    class="flex items-center px-4 py-2 text-black text-dropdown font-semibold hover:text-primary">
                    <img src="{{ asset('images/help1.svg') }}" alt="Help Center" class="h-5 w-5 mr-3">
                    Help Center
                </a> -->
                <!-- @if (authUser())
                <a href="{{ LaravelLocalization::localizeUrl('/') }}"
                    class="flex items-center px-4 py-2 text-black text-dropdown font-semibold hover:text-primary">
                    <img src="{{ asset('images/heart1.svg') }}" alt="Wish List" class="h-5 w-5 mr-3">
                    {{ __('Wish List') }}
                </a>
                @endif -->
                <!-- <a href="#" id="otp-btn"
                    class="flex items-center px-4 py-2 text-black text-dropdown font-semibold hover:text-primary">
                    <img src="{{ asset('images/manage1.svg') }}" alt="OTP" class="h-5 w-5 mr-3">
                    OTP
                </a> -->
                @if (!authUser())
                <a href="#"
                    class="flex items-center px-5 py-3 text-black text-dropdown font-semibold hover:bg-BackgroundType hover:text-primary transition-all duration-200 mx-2 my-1 rounded-xl login-btn">
                    <img src="{{ asset('images/login.svg') }}" alt="Login" class="cursor-pointer h-5 w-5 mr-3 rtl:ml-3">
                    {{ __('Log in / Sign up') }}
                </a>
                @endif
                @if (authUser())
                <form method="POST" x-data="logoutHandler('{{ route('logout') }}')" x-on:submit.prevent="submitForm"
                    data-title="{{ __('Are you sure?') }}"
                    data-description="{{ __('You will be logged out of your account.') }}"
                    data-confirm="{{ __('Yes, log out') }}" data-cancel="{{ __('Cancel') }}" \
                    data-success-title="{{ __('Logged out') }}"
                    data-success-description="{{ __('You have been successfully logged out.') }}"
                    class="cursor-pointer flex items-center px-5 py-3 text-black text-dropdown font-semibold hover:bg-BackgroundType hover:text-primary transition-all duration-200 mx-2 my-1 rounded-xl">
                    @csrf
                    <button type="submit" class="cursor-pointer flex items-center w-full">
                        <img src="{{ asset('images/login.svg') }}" alt="Log out" class="h-5 w-5 mr-3">
                        {{ __('Log out') }}
                    </button>
                </form>
                @endif

            </div>
            @include('components.authentication.email-login-modal')
            @include('components.authentication.phone-login-modal')
            @include('components.authentication.otp-modal')
            @include('components.authentication.update-phone-otp-modal')
            @include('components.authentication.update-email-otp-modal')
                </div>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="block lg:hidden p-2.5 rounded-xl hover:bg-BackgroundType cursor-pointer transition-all duration-200 border border-bordercard">
                <!-- Hamburger Icon -->
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-customgray" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </div>
</nav>

<!-- Overlay for Mobile Menu -->
<div id="mobile-menu-overlay" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-40 hidden"></div>

<!-- Mobile Menu -->
<div id="mobile-menu"
    class="fixed top-0 right-0 h-full w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-500 ease-in-out z-50">
    <div class="flex items-center justify-between p-6 border-b border-bordercard">
        <!-- Close Menu Button -->
        <button id="close-mobile-menu" class="p-2.5 rounded-xl hover:bg-BackgroundType cursor-pointer transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-customgray" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <!-- Mobile Language and Currency Selector -->
        <div x-data="{
            open: false,
            selectedLang: '{{ Str::upper(LaravelLocalization::getCurrentLocale())}}',
            selectedCurrency: '{{ session()->get('currency')  }}',
            get display() { return `${this.selectedLang}/${this.selectedCurrency}` }
        }">
            <button @click="open = !open" class="p-2.5 rounded-xl hover:bg-BackgroundType flex items-center gap-2 transition-all duration-200 border border-bordercard">
                <span x-text="display" class="text-sm font-semibold text-black"></span>
                <img src="{{ asset('images/angeldown.svg') }}" alt=""
                    class="w-4 h-4 transition-transform duration-300" :class="{ 'rotate-180': open }">
            </button>

            <!-- Mobile Language and Currency Dropdown -->
            <div x-show="open" @click.away="open = false"
                class="absolute right-0 mt-3 bg-white shadow-hover rounded-2xl p-5 w-72 mx-4 border border-bordercard"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 transform -translate-y-2"
                x-transition:enter-end="opacity-100 transform translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 transform translate-y-0"
                x-transition:leave-end="opacity-0 transform -translate-y-2">

                <!-- Currency Section -->
                <div class="mb-5">
                    <h3 class="text-md font-bold mb-3 text-black"> {{ __('Select Currency') }} </h3>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach ($currencies as $currency)
                        <a rel="alternate" href="{{ route('currency.switch', $currency['code']) }}">
                            <label
                                class="flex items-center p-2.5 border border-bordercard rounded-xl cursor-pointer hover:bg-BackgroundType hover:border-primary transition-all duration-200
                                    @if ($currency['code'] == session()->get('currency')) bg-primary/10 border-primary @endif">
                                <span class="text-sm text-black font-medium"> {{ __($currency['name']) }} </span>
                            </label>
                        </a>
                        @endforeach
                    </div>
                </div>

                <!-- Language Section -->
                <div>
                    <h3 class="text-md font-bold mb-3 text-black"> {{ __('Select Language') }}</h3>
                    <div class="grid grid-cols-2 gap-2">
                        @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                            @if($localeCode !== 'zh')
                                <a rel="alternate" hreflang="{{ $localeCode }}"
                                    href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                                    <label
                                        class="flex items-center p-2.5 border border-bordercard rounded-xl cursor-pointer hover:bg-BackgroundType hover:border-primary transition-all duration-200
                                                    @if ($localeCode == app()->getLocale()) bg-primary/10 border-primary @endif">
                                        <span class="text-sm text-black font-medium">{{ $properties['native'] }}</span>
                                    </label>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex flex-col gap-3 mt-8 px-6">
        <a href="{{ LaravelLocalization::localizeUrl('/') }}"
            class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">{{ __('Home') }}</a>
        <a href="{{ LaravelLocalization::localizeUrl('/experience?type=1') }}"
            class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">
            {{ __('Experience') }}
            </a>
            <a href="{{ LaravelLocalization::localizeUrl('/stay?type=2') }}" class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">
                {{ __('Stay') }}</a>
            <a href="{{ LaravelLocalization::localizeUrl('/media') }}" class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">
                {{ __('Media') }}</a>
            <a href="{{ LaravelLocalization::localizeUrl('/blog') }}" class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">
                {{ __('Blog') }}</a>
            <a href="{{ LaravelLocalization::localizeUrl('/b2b') }}" class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">
                {{ __('B2b') }}</a>
            <a href="{{ env('HOST_WEBSITE', request()->url()) }}" target="_blank" class="text-customgray hover:text-primary hover:bg-BackgroundType px-4 py-3 rounded-xl font-medium transition-all duration-200">
            {{ __('Try Hosting') }}</a>
    </nav>
</div>

<script>
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeMobileMenuBtn = document.getElementById('close-mobile-menu');
    const overlay = document.getElementById('mobile-menu-overlay');

    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.remove('translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    });

    function closeMobileMenu() {
        mobileMenu.classList.add('translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    closeMobileMenuBtn.addEventListener('click', closeMobileMenu);
    overlay.addEventListener('click', closeMobileMenu);
</script>