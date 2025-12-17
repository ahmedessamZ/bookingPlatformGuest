<div id="phone-login-modal"
    class="fixed inset-0 bg-gradient-to-br from-black/90 via-primary/80 to-reviews/80 backdrop-blur-sm flex items-center justify-center z-50 transition-all duration-300 hidden">
    <div class="bg-white p-10 lg:p-12 rounded-3xl w-[90%] max-w-[600px] max-h-[90vh] overflow-y-auto relative transform transition-all duration-300 scale-75 shadow-2xl border-2 border-primary/20">

        <!-- DRAMATIC GRADIENT HEADER -->
        <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-r from-primary via-reviews to-yellow rounded-t-3xl -z-10"></div>

        <!-- Header with HUGE Logo and Close Button -->
        <div class="flex justify-between items-center mb-8">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-16 h-16 relative z-10">
            <button id="close-phone-login" class="w-12 h-12 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300 cursor-pointer">
                <img src="{{ asset('images/close-btn.svg') }}" alt="close button" class="w-6 h-6">
            </button>
        </div>

        <!-- Main Content -->
        <form class="space-y-8 px-2 lg:px-4" x-data="loginFormHandler('{{ route('submit.login') }}')"
            x-on:submit.prevent="submitForm" action="{{ route('submit.login') }}" method="POST"
            data-form-name="phone_login">
            @csrf
            {!! Lunaweb\RecaptchaV3\Facades\RecaptchaV3::field('phone_login') !!}

            <!-- BIG HEADING -->
            <div class="text-center mt-6">
                <h2 class="text-4xl lg:text-5xl font-black text-black mb-4">
                    <span class="bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                        {{ __('Login or Sign Up') }}
                    </span>
                </h2>
                <p class="text-black text-lg font-medium">
                    {{ __('Enter your phone number to login or sign up.') }}
                </p>
            </div>

            <!-- Phone Input - CARD STYLE -->
            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                <label for="phone" class="flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-phone text-white text-lg"></i>
                    </div>
                    <span class="text-lg font-black text-black">{{ __('Phone Number') }}</span>
                </label>
                <input type="tel" id="phone" name="phone"
                    class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-left">
                <input type="hidden" name="country_code" id="country_code">
                <div class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="phoneMessage"></div>
                <div class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="country_codeMessage"></div>
            </div>

            <input type="hidden" name="login_method" value="phone">

            <!-- Company Checkbox - CARD STYLE -->
            <label for="company_type" class="flex items-center gap-4 cursor-pointer bg-white hover:bg-BackgroundType p-5 rounded-2xl transition-all duration-300 border-2 border-bordercard hover:border-primary shadow-md">
                <input type="checkbox" id="company_type" name="company_type" value="1"
                    class="h-6 w-6 text-primary focus:ring-primary border-gray-300 rounded-lg">
                <span class="block text-base font-bold text-gray-900">
                    {{ __('Continue as a company') }}
                </span>
            </label>

            <!-- MASSIVE Continue Button -->
            <button type="submit"
                class="w-full py-6 bg-gradient-to-r from-primary via-reviews to-yellow text-white text-xl font-black rounded-2xl hover:shadow-2xl hover:scale-105 transition-all duration-300 shadow-lg cursor-pointer">
                <span x-show="!loading">
                    <i class="fas fa-arrow-right me-2"></i>
                    {{ __('Continue') }}
                </span>
                <div x-show="loading"
                    class="animate-spin inline-block size-8 border-[3px] border-current border-t-transparent text-white rounded-full"
                    role="status" aria-label="loading">
                    <span class="sr-only"> {{ __('Loading...') }} </span>
                </div>
            </button>

            <!-- Divider - BOLD STYLE -->
            <div class="relative my-8">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t-2 border-bordercard"></div>
                </div>
                <div class="relative flex justify-center">
                    <span class="px-6 py-2 bg-white text-customgray font-black text-base rounded-full shadow-md">
                        {{ __('Or') }}
                    </span>
                </div>
            </div>

            <!-- Social Login Buttons - BIG CARDS -->
            <div class="space-y-4">
                <button type="button" onclick="window.location.href='{{ route('google.login') }}'"
                    class="w-full py-5 px-6 bg-white border-2 border-bordercard hover:border-primary rounded-2xl flex items-center justify-center gap-4 hover:bg-BackgroundType hover:shadow-lg transition-all duration-300 cursor-pointer shadow-md">
                    <img src="{{ asset('images/google.svg') }}" alt="Google" class="w-8 h-8" />
                    <span class="text-lg font-bold text-black">{{ __('Continue with Google') }}</span>
                </button>
                <button type="button" id="login-with-email"
                    class="w-full py-5 px-6 bg-white border-2 border-bordercard hover:border-primary rounded-2xl flex items-center justify-center gap-4 hover:bg-BackgroundType hover:shadow-lg transition-all duration-300 cursor-pointer shadow-md">
                    <img src="{{ asset('images/mail.svg') }}" alt="Mail" class="w-8 h-8" />
                    <span class="text-lg font-bold text-black">{{ __('Continue with Email') }}</span>
                </button>
            </div>
        </form>
    </div>
</div>