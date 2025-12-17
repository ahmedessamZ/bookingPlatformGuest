<div id="otp-modal"
    class="hidden fixed inset-0 bg-gradient-to-br from-black/90 via-primary/80 to-reviews/80 backdrop-blur-sm flex items-center justify-center z-50 opacity-0 transition-all duration-300">
    <div class="bg-white p-10 lg:p-12 rounded-3xl w-[90%] max-w-[650px] max-h-[90vh] overflow-y-auto relative transform transition-all duration-300 scale-75 shadow-2xl border-2 border-primary/20">

        <!-- DRAMATIC GRADIENT HEADER -->
        <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-r from-primary via-reviews to-yellow rounded-t-3xl -z-10"></div>

        <!-- Header with HUGE Logo and Close Button -->
        <div class="flex justify-between items-center mb-8">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-16 h-16 relative z-10">
            <button id="close-otp-modal" class="w-12 h-12 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300 cursor-pointer">
                <img src="{{ asset('images/close-btn.svg') }}" alt="close button" class="w-6 h-6">
            </button>
        </div>

        <div class="px-2 lg:px-4">
            <!-- BIG HEADING -->
            <div class="text-center mt-6 mb-10">
                <h2 class="text-4xl lg:text-5xl font-black text-black mb-4">
                    <span class="bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                        {{ __('Enter OTP') }}
                    </span>
                </h2>
                <p class="text-lg font-medium text-black mb-2">
                    {{ __('A 4-digit code has been sent.') }}
                </p>
                <p class="text-base text-customgray">
                    {{ __('Please enter it below to verify your account.') }}
                </p>
            </div>

            <!-- OTP Input Group -->
            <form class="space-y-8" x-data="otpFormHandler('{{ route('submit.login.otp') }}')" x-on:submit.prevent="submitForm"
                action="{{ route('submit.login.otp') }}" method="POST">
                @csrf

                <!-- HUGE OTP INPUTS - Card Background -->
                <div class="bg-BackgroundType rounded-2xl p-8 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                    <label for="otp" class="flex items-center justify-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-lock text-white text-lg"></i>
                        </div>
                        <span class="text-xl font-black text-black">{{ __('Enter OTP') }}</span>
                    </label>

                    <div class="verify-form-inputs flex justify-center mb-4" dir="ltr">
                        <div class="flex gap-x-4" data-hs-pin-input='{"availableCharsRE": "^[0-9]+$"}'>
                            <input type="text"
                                name="otp[]"
                                class="block w-[70px] h-[70px] text-center border-2 border-bordercard rounded-2xl text-3xl font-black
                                [&::-webkit-outer-spin-button]:appearance-none
                                [&::-webkit-inner-spin-button]:appearance-none
                                focus:border-primary focus:ring-0 focus:shadow-lg
                                disabled:opacity-40 disabled:cursor-not-allowed
                                transition-all duration-300 bg-white hover:border-primary"
                                type="tel"
                                data-hs-pin-input-item=""
                                autocomplete="one-time-code"
                                inputmode="numeric"
                                maxlength="1">
                            <input type="text"
                                name="otp[]"
                                class="block w-[70px] h-[70px] text-center border-2 border-bordercard rounded-2xl text-3xl font-black
                                [&::-webkit-outer-spin-button]:appearance-none
                                [&::-webkit-inner-spin-button]:appearance-none
                                focus:border-primary focus:ring-0 focus:shadow-lg
                                disabled:opacity-40 disabled:cursor-not-allowed
                                transition-all duration-300 bg-white hover:border-primary"
                                type="tel"
                                data-hs-pin-input-item=""
                                inputmode="numeric"
                                maxlength="1">
                            <input type="text"
                                name="otp[]"
                                class="block w-[70px] h-[70px] text-center border-2 border-bordercard rounded-2xl text-3xl font-black
                                [&::-webkit-outer-spin-button]:appearance-none
                                [&::-webkit-inner-spin-button]:appearance-none
                                focus:border-primary focus:ring-0 focus:shadow-lg
                                disabled:opacity-40 disabled:cursor-not-allowed
                                transition-all duration-300 bg-white hover:border-primary"
                                type="tel"
                                data-hs-pin-input-item=""
                                inputmode="numeric"
                                maxlength="1">
                            <input type="text"
                                name="otp[]"
                                class="block w-[70px] h-[70px] text-center border-2 border-bordercard rounded-2xl text-3xl font-black
                                [&::-webkit-outer-spin-button]:appearance-none
                                [&::-webkit-inner-spin-button]:appearance-none
                                focus:border-primary focus:ring-0 focus:shadow-lg
                                disabled:opacity-40 disabled:cursor-not-allowed
                                transition-all duration-300 bg-white hover:border-primary"
                                type="tel"
                                data-hs-pin-input-item=""
                                inputmode="numeric"
                                maxlength="1">
                        </div>
                    </div>
                </div>

                <!-- token hidden input -->
                <input type="hidden" class="verification_token" name="token" value="">

                <!-- MASSIVE Verify Button -->
                <button type="submit"
                    class="w-full py-6 bg-gradient-to-r from-primary via-reviews to-yellow text-white text-xl font-black rounded-2xl hover:shadow-2xl hover:scale-105 transition-all duration-300 shadow-lg cursor-pointer">
                    <span x-show="!loading">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ __('Verify') }}
                    </span>
                    <div x-show="loading"
                        class="animate-spin inline-block size-8 border-[3px] border-current border-t-transparent text-white rounded-full"
                        role="status" aria-label="loading">
                        <span class="sr-only"> {{ __('Loading...') }} </span>
                    </div>
                </button>

                <!-- Error/Success Messages -->
                <div class="error-container text-red-500 text-base font-bold text-center" x-show="errorMessage" x-text="errorMessage">
                </div>

                <div class="success-container text-center text-base font-bold text-green-500" x-show="successMessage"
                    x-text="successMessage"></div>
            </form>

            <!-- Resend Section - Card Style -->
            <div class="text-center mt-8">
                <form class="space-y-4"
                    x-data="resendOtpFormHandler('{{ route('submit.login.resend-otp') }}')"
                    x-on:submit.prevent="submitForm"
                    data-title="{{ __('Are you sure?') }}"
                    data-description="{{ __('We will resend the OTP code') }}"
                    data-confirm="{{ __('Yes, Send') }}" data-cancel="{{ __('Cancel') }}"
                    data-success-title="{{ __('Resent!') }}"
                    data-success-description="{{ __('Code have been successfully resent.') }}"
                    action="{{ route('submit.login.resend-otp') }}" method="POST" data-form-name="resend_otp">
                    @csrf
                    {!! Lunaweb\RecaptchaV3\Facades\RecaptchaV3::field('resend_otp') !!}
                    <!-- token hidden input -->
                    <input type="hidden" class="verification_token" name="token" value="">
                    <input type="hidden" id="verification-type" value="">

                    <div class="bg-BackgroundType p-5 rounded-2xl border-2 border-bordercard">
                        <span class="text-base text-black font-medium">{{ __('Didn\'t receive code?') }}</span>
                        <button type="submit" class="text-primary hover:underline ml-2 cursor-pointer font-bold text-base">
                            {{ __('Resend OTP') }}
                        </button>
                    </div>

                    <div class="space-y-3">
                        <button type="button" id="login-with-email-verification" style="margin-top: 10px; display: none;"
                            class="w-full py-5 px-6 bg-white border-2 border-bordercard hover:border-primary rounded-2xl flex items-center justify-center gap-4 hover:bg-BackgroundType hover:shadow-lg transition-all duration-300 cursor-pointer shadow-md">
                            <img src="{{ asset('images/mail.svg') }}" alt="email" class="w-8 h-8" />
                            <span class="text-lg font-bold text-black">{{ __('Continue with Email') }}</span>
                        </button>
                        <button type="button" id="login-with-phone-verification" style="margin-top: 10px; display: none;"
                            class="w-full py-5 px-6 bg-white border-2 border-bordercard hover:border-primary rounded-2xl flex items-center justify-center gap-4 hover:bg-BackgroundType hover:shadow-lg transition-all duration-300 cursor-pointer shadow-md">
                            <img src="{{ asset('images/phone.svg') }}" alt="phone" class="w-8 h-8" />
                            <span class="text-lg font-bold text-black">{{ __('Continue with Phone') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get elements
        const otpBtn = document.getElementById('otp-btn');
        const otpModal = document.getElementById('otp-modal');
        const closeOtpModal = document.getElementById('close-otp-modal');
        const userMenu = document.getElementById('user-menu');
        // const otpInputs = document.querySelectorAll('#otp-form input[type="text"]');
        const otpInputs = document.querySelectorAll('[data-hs-pin-input-item]');
        const otpForm = document.getElementById('otp-form');
        const resendBtn = document.getElementById('resend-otp');

        // Show modal
        otpBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            userMenu.classList.add('hidden');
            otpModal.classList.remove('hidden');
            setTimeout(() => {
                otpModal.classList.add('opacity-100');
                otpModal.querySelector('.bg-white').classList.remove('scale-75');
                otpModal.querySelector('.bg-white').classList.add('scale-100');
                otpInputs[0]?.focus();
            }, 10);
        });

        // Close modal function
        const closeModal = () => {
            otpModal.classList.remove('opacity-100');
            otpModal.querySelector('.bg-white').classList.remove('scale-100');
            otpModal.querySelector('.bg-white').classList.add('scale-75');
            setTimeout(() => {
                otpModal.classList.add('hidden');
            }, 300);
        };

        // Close modal button click
        closeOtpModal?.addEventListener('click', closeModal);

        // Close on outside click
        otpModal?.addEventListener('click', function(e) {
            if (e.target === otpModal) {
                closeModal();
            }
        });

        // Initially disable all inputs except the first one
        otpInputs.forEach((input, index) => {
            if (index > 0) {
                input.disabled = true;
                input.classList.add('bg-gray-50');
            }
        });

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // Remove non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');

                // Enable and focus next input if value is entered
                if (this.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].disabled = false;
                    otpInputs[index + 1].classList.remove('bg-gray-50');
                    otpInputs[index + 1].focus();
                }

                // If current input is cleared, disable all subsequent inputs
                if (this.value.length === 0) {
                    for (let i = index + 1; i < otpInputs.length; i++) {
                        otpInputs[i].disabled = true;
                        otpInputs[i].classList.add('bg-gray-50');
                        otpInputs[i].value = '';
                    }
                }
            });

            input.addEventListener('keydown', function(e) {
                // Handle backspace
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    otpInputs[index - 1].focus();
                    for (let i = index; i < otpInputs.length; i++) {
                        otpInputs[i].disabled = true;
                        otpInputs[i].classList.add('bg-gray-50');
                        otpInputs[i].value = '';
                    }
                }
            });
        });

    });
</script>