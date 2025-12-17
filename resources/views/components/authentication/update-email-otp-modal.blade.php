<div id="update-email-otp-modal"
    class="hidden fixed inset-0 bg-gradient-to-br from-black/90 via-primary/80 to-reviews/80 backdrop-blur-sm flex items-center justify-center z-50 opacity-0 transition-all duration-300">
    <div class="bg-white p-10 lg:p-12 rounded-3xl w-[90%] max-w-[650px] max-h-[90vh] overflow-y-auto relative transform transition-all duration-300 scale-75 shadow-2xl border-2 border-primary/20">

        <!-- DRAMATIC GRADIENT HEADER -->
        <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-r from-primary via-reviews to-yellow rounded-t-3xl -z-10"></div>

        <!-- Header with HUGE Logo and Close Button -->
        <div class="flex justify-between items-center mb-8">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-16 h-16 relative z-10">
            <button id="close-update-email-otp-modal" class="w-12 h-12 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300 cursor-pointer">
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
            <form class="space-y-8" x-data="otpFormHandler('{{ route('submit.update.email.otp') }}')" x-on:submit.prevent="submitForm"
                action="{{ route('submit.update.email.otp') }}" method="POST">
                @csrf

                <!-- Add hidden inputs for email and country code -->
                <input type="hidden" name="email" id="update-transfered-email">

                <!-- HUGE OTP INPUTS - Card Background -->
                <div class="bg-BackgroundType rounded-2xl p-8 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                    <label for="otp" class="flex items-center justify-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-envelope text-white text-lg"></i>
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
                                data-hs-pin-email-item=""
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
                                data-hs-pin-email-item=""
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
                                data-hs-pin-email-item=""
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
                                data-hs-pin-email-item=""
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
                    x-data="resendOtpFormHandler('{{ route('submit.profile.resend-otp') }}')"
                    x-on:submit.prevent="submitForm"
                    data-title="{{ __('Are you sure?') }}"
                    data-description="{{ __('We will resend the OTP code') }}"
                    data-confirm="{{ __('Yes, Send') }}" data-cancel="{{ __('Cancel') }}"
                    data-success-title="{{ __('Resent!') }}"
                    data-success-description="{{ __('Code have been successfully resent.') }}"
                    action="{{ route('submit.profile.resend-otp') }}" method="POST" data-form-name="resend_otp">
                    @csrf
                    {!! Lunaweb\RecaptchaV3\Facades\RecaptchaV3::field('resend_otp') !!}
                    <!-- token hidden input -->
                    <input type="hidden" class="verification_token" name="token" value="">

                    <div class="bg-BackgroundType p-5 rounded-2xl border-2 border-bordercard">
                        <span class="text-base text-black font-medium">{{ __('Didn\'t receive code?') }}</span>
                        <button type="submit" class="text-primary hover:underline ml-2 cursor-pointer font-bold text-base">
                            {{ __('Resend OTP') }}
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
        const updateEmailOtpModal = document.getElementById('update-email-otp-modal');
        if (!updateEmailOtpModal) return;

        const otpInputs = updateEmailOtpModal.querySelectorAll('input[data-hs-pin-email-item]');
        
        // Initially disable all inputs except the first one
        otpInputs.forEach((input, index) => {
            if (index === 0) {
                input.disabled = false;
            } else {
                input.disabled = true;
            }
        });

        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // Remove non-numeric characters
                this.value = this.value.replace(/[^0-9]/g, '');
                
                if (this.value.length === 1) {
                    // Enable and focus next input if available
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].disabled = false;
                        otpInputs[index + 1].focus();
                    }
                } else if (this.value.length === 0) {
                    // If current input is empty, disable all following inputs
                    for (let i = index + 1; i < otpInputs.length; i++) {
                        otpInputs[i].disabled = true;
                        otpInputs[i].value = '';
                    }
                }
            });

            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    otpInputs[index - 1].focus();
                    // Disable current and subsequent inputs
                    for (let i = index; i < otpInputs.length; i++) {
                        otpInputs[i].disabled = true;
                        otpInputs[i].value = '';
                    }
                }
            });
        });

        const updateEmailOtpBtn = document.getElementById('update-email-otp-btn');
        const updateEmailCloseOtpModal = document.getElementById('close-update-email-otp-modal');
        const updateEmailUserMenu = document.getElementById('user-menu');
        const updateEmailOtpInputs = document.querySelectorAll('#update-email-otp-form input[type="text"]');
        const updateEmailOtpForm = document.getElementById('update-email-otp-form');
        const updateEmailResendBtn = document.getElementById('update-email-resend-otp');

        // Show modal
        updateEmailOtpBtn?.addEventListener('click', function(e) {
            e.preventDefault();
            updateEmailUserMenu.classList.add('hidden');
            updateEmailOtpModal.classList.remove('hidden');
            setTimeout(() => {
                updateEmailOtpModal.classList.add('opacity-100');
                updateEmailOtpModal.querySelector('.bg-white').classList.remove('scale-75');
                updateEmailOtpModal.querySelector('.bg-white').classList.add('scale-100');
                updateEmailOtpInputs[0]?.focus();
            }, 10);
        });

        // Close modal function
        const closeModal = () => {
            updateEmailOtpModal.classList.remove('opacity-100');
            updateEmailOtpModal.querySelector('.bg-white').classList.remove('scale-100');
            updateEmailOtpModal.querySelector('.bg-white').classList.add('scale-75');
            setTimeout(() => {
                updateEmailOtpModal.classList.add('hidden');
            }, 300);
        };

        // Close modal button click
        updateEmailCloseOtpModal?.addEventListener('click', closeModal);

        // Close on outside click
        updateEmailOtpModal?.addEventListener('click', function(e) {
            if (e.target === updateEmailOtpModal) {
                closeModal();
            }
        });
    });
</script>