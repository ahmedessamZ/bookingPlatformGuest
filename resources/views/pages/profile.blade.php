<x-layout.app-layout>

    @section('page-title', __('Booking') .' | '. __('Profile'))

    @section('meta-data')
    <meta name="description" content="Booking Profile Page">
    @endsection

    <!-- DRAMATIC NEW BACKGROUND -->
    <div class="bg-gradient-to-br from-BackgroundType to-background min-h-screen md:px-5 xl:px-32 2xl:px-62">
        <div class="w-full rounded-lg p-4 md:p-6">

            <!-- MASSIVE GRADIENT HEADER -->
            <div class="relative mb-12 mt-32 overflow-hidden rounded-3xl bg-gradient-to-r from-primary via-reviews to-yellow p-8 lg:p-12 shadow-2xl">
                <div class="relative z-10 flex items-center gap-6">
                    <button onclick="window.history.back()" class="w-14 h-14 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300">
                        <img src="{{ asset('images/angelright.svg') }}" alt="back icon" class="w-6 h-6 brightness-0 invert">
                    </button>
                    <h1 class="text-4xl lg:text-5xl font-black text-white">
                        {{ __('Manage your profile') }}
                    </h1>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-8">

                <!-- Content Section -->
                <div class="flex-1 flex flex-col items-center text-center">

                    <!-- MASSIVE TABS - Card Style -->
                    <div class="inline-flex bg-white p-2 rounded-2xl shadow-xl gap-3 border-2 border-primary/20">
                        <a href="{{ route('profile.index') }}" class="tab-btn px-10 py-4 bg-gradient-to-r from-primary to-reviews text-white flex items-center justify-center rounded-xl text-lg font-black shadow-lg transition-all duration-300"
                            data-tab="profile" type="button">
                            <i class="fas fa-user me-2"></i>
                            {{ __('Profile') }}
                        </a>
                        <a href="{{ route('bookings.index') }}?status={{ null }}" class="tab-btn px-10 py-4 flex items-center justify-center bg-BackgroundType text-primary rounded-xl text-lg font-black hover:shadow-lg transition-all duration-300"
                            data-tab="history" type="button">
                            <i class="fas fa-history me-2"></i>
                            {{ __('Bookings History') }}
                        </a>
                    </div>

                    <!-- Profile Content -->
                    <div class="w-full mt-12">
                        <!-- Profile Content -->
                        <div data-content="profile" class="w-full">
                            <div class="grid grid-cols-12 gap-4 lg:gap-24">

                                <div class="col-span-12 lg:col-span-8 space-y-6">

                                    <x-profile-form :user="$user" />

                                    <!-- MASSIVE SECTION DIVIDER -->
                                    <div class="my-12 border-t-2 border-bordercard"></div>

                                    <!-- CHANGE PHONE - BIG CARD -->
                                    <div class="bg-white rounded-3xl p-8 shadow-card border-2 border-primary/20">
                                        <h2 class="text-3xl font-black text-black mb-8 flex items-center gap-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                                <i class="fas fa-phone text-white"></i>
                                            </div>
                                            {{ __('Change Phone') }}
                                        </h2>

                                        <form x-data="phoneFormHandler('{{ route('profile.phone.update') }}')" x-on:submit.prevent="submitForm"
                                            action="{{ route('profile.phone.update') }}" method="POST" data-form-name="phone_update">
                                            @csrf
                                            {!! Lunaweb\RecaptchaV3\Facades\RecaptchaV3::field('phone_update') !!}
                                            <div class="space-y-6">
                                                <!-- Phone Input - CARD STYLE -->
                                                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                                                    <label for="updatePhone" class="flex items-center gap-3 mb-4">
                                                        <span class="text-lg font-black text-black">{{ __('Phone Number') }}</span>
                                                    </label>
                                                    <input type="tel" id="updatePhone" name="phone_number" value="{{ auth('api')->user()->phone }}"
                                                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-left">
                                                    <input type="hidden" name="country_code_number" id="updateCountryCode" value="{{ auth('api')->user()->c_code }}">
                                                    <div class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="phone_numberMessage"></div>
                                                    <div class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="country_code_numberMessage"></div>
                                                </div>

                                                <!-- MASSIVE UPDATE BUTTON -->
                                                <div>
                                                    <button
                                                        type="submit"
                                                        class="cursor-pointer bg-gradient-to-r from-primary via-reviews to-yellow text-white w-full py-6 text-xl font-black rounded-2xl hover:shadow-2xl hover:scale-105 transition-all duration-300 shadow-lg">
                                                        <span x-show="!loading">
                                                            <i class="fas fa-save me-2"></i>
                                                            {{ __('Update') }}
                                                        </span>
                                                        <div x-show="loading" class="animate-spin inline-block size-8 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading">
                                                            <span class="sr-only">Loading...</span>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Error/Success Messages -->
                                            <div class="error-container text-red-500 text-base font-bold mt-4 text-center" x-show="errorMessage" x-text="errorMessage"></div>
                                            <div class="success-container text-center mt-4 text-green-500 text-base font-bold" x-show="successMessage" x-text="successMessage"></div>
                                        </form>
                                    </div>

                                    <!-- CHANGE EMAIL - BIG CARD -->
                                    <div class="bg-white rounded-3xl p-8 shadow-card border-2 border-primary/20">
                                        <h2 class="text-3xl font-black text-black mb-8 flex items-center gap-3">
                                            <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                                <i class="fas fa-envelope text-white"></i>
                                            </div>
                                            {{ __('Change Email') }}
                                        </h2>

                                        <form x-data="emailFormHandler('{{ route('profile.email.update') }}')" x-on:submit.prevent="submitForm"
                                            action="{{ route('profile.email.update') }}" method="POST" data-form-name="email_update">
                                            @csrf
                                            {!! Lunaweb\RecaptchaV3\Facades\RecaptchaV3::field('email_update') !!}
                                            <div class="space-y-6">
                                                <!-- Email Input - CARD STYLE -->
                                                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                                                    <label for="updateEmail" class="flex items-center gap-3 mb-4">
                                                        <span class="text-lg font-black text-black">{{ __('Email') }}</span>
                                                    </label>
                                                    <input type="email" id="updateEmail" name="updateEmail" value="{{ auth('api')->user()->email }}"
                                                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-left">
                                                    <div class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="updateEmailMessage"></div>
                                                </div>

                                                <!-- MASSIVE UPDATE BUTTON -->
                                                <div>
                                                    <button
                                                        type="submit"
                                                        class="cursor-pointer bg-gradient-to-r from-primary via-reviews to-yellow text-white w-full py-6 text-xl font-black rounded-2xl hover:shadow-2xl hover:scale-105 transition-all duration-300 shadow-lg">
                                                        <span x-show="!loading">
                                                            <i class="fas fa-save me-2"></i>
                                                            {{ __('Update') }}
                                                        </span>
                                                        <div x-show="loading" class="animate-spin inline-block size-8 border-[3px] border-current border-t-transparent text-white rounded-full" role="status" aria-label="loading">
                                                            <span class="sr-only">Loading...</span>
                                                        </div>
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Error/Success Messages -->
                                            <div class="error-container text-red-500 text-base font-bold mt-4 text-center" x-show="errorMessage" x-text="errorMessage"></div>
                                            <div class="success-container text-center mt-4 text-green-500 text-base font-bold" x-show="successMessage" x-text="successMessage"></div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Right Column - Image -->
                                <div class="col-span-12 lg:col-span-4 flex flex-col items-center justify-center">
                                    <img src="{{ asset('images/profile-data.svg') }}" alt="Profile Picture" class="w-full rounded-lg hidden lg:block">
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

</x-layout.app-layout>