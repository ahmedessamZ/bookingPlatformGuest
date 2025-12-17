<!-- Profile form - NO LOADER, DIRECT RENDER -->
<div class="bg-white rounded-3xl p-8 shadow-card border-2 border-primary/20">
    
    <form x-data="profileFormHandler('{{ route('profile.update') }}')" x-on:submit.prevent="submitForm"
        action="{{ route('profile.update') }}" method="POST">
        @csrf

        <!-- BIG HEADING -->
        <h2 class="text-3xl font-black text-black mb-8 flex items-center gap-3">
            <div class="w-12 h-12 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                <i class="fas fa-user-circle text-white"></i>
            </div>
            {{ __('Profile Information') }}
        </h2>

        <div class="space-y-8">
            <!-- MASSIVE Profile Picture Section -->
            <div class="bg-BackgroundType rounded-2xl p-8 border-2 border-transparent hover:border-primary transition-all duration-300 text-center">
                <label class="flex flex-col items-center gap-6 mb-6">
                    <div class="relative">
                        <img
                            id="preview_img"
                            class="h-32 w-32 object-cover rounded-full border-4 border-primary shadow-2xl hover:scale-110 transition-all duration-300"
                            src="{{ ($profilePic = $user->getProfilePictureAttribute()) ? $profilePic->getUrl() : asset('images/logo-icon.png.png') }}"
                            alt="Current profile photo" />
                        <div class="absolute bottom-0 right-0 w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-camera text-white"></i>
                        </div>
                    </div>
                    <span class="text-lg font-black text-black">{{ __('Profile Picture') }}</span>
                </label>

                <div class="text-center">
                    <div class="block">
                        <label for="fileInput" class="cursor-pointer inline-flex items-center gap-3 px-8 py-4 bg-white border-2 border-bordercard hover:border-primary rounded-2xl text-base font-bold text-black hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-upload text-primary"></i>
                            {{ __('Choose file') }}
                        </label>
                        <input
                            type="file"
                            name="image"
                            accept="image/*"
                            id="fileInput"
                            class="hidden" />
                    </div>
                    <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="imageMessage"></span>
                </div>
            </div>

            <!-- Name Fields - CARD STYLE -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- First Name -->
                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                    <label class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <span class="text-base font-black text-black">{{ __('first_name') }} <span class="text-red-500">*</span></span>
                    </label>
                    <input
                        type="text"
                        name="first_name"
                        placeholder="{{ __('Enter your first name') }}"
                        value="{{ $user->first_name }}"
                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400" />
                    <div class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="first_nameMessage"></div>
                </div>

                <!-- Last Name -->
                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                    <label class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user text-white"></i>
                        </div>
                        <span class="text-base font-black text-black">{{ __('last_name') }} <span class="text-red-500">*</span></span>
                    </label>
                    <input
                        type="text"
                        name="last_name"
                        value="{{ $user->last_name }}"
                        placeholder="{{ __('Enter your last name') }}"
                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400" />
                    <span class="text-red-500 text-sm font-bold invalid-feedback mt-2" id="last_nameMessage"></span>
                </div>
            </div>

            <!-- Country & Gender - CARD STYLE -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Country -->
                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                    <label class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-globe text-white"></i>
                        </div>
                        <span class="text-base font-black text-black">{{ __('country') }} <span class="text-red-500">*</span></span>
                    </label>
                    <x-forms.inputs.country selectedCountry="{{ $user->country_id }}" />
                    <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="countryMessage"></span>
                </div>

                <!-- Gender -->
                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                    <label class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-venus-mars text-white"></i>
                        </div>
                        <span class="text-base font-black text-black">{{ __('gender') }} <span class="text-red-500">*</span></span>
                    </label>
                    <select
                        name="gender_id"
                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-gray-400 bg-no-repeat bg-[position:right_1rem_center] rtl:!bg-[position:1rem_center]">
                        <option value="" disabled selected>
                            {{ __('select your gender') }}
                        </option>
                        <option value="{{ App\Enum\GenderType::MALE->value }}" @if (App\Enum\GenderType::MALE->value == $user->gender) selected @endif>
                            {{ __('Male') }}
                        </option>
                        <option value="{{ App\Enum\GenderType::FEMALE->value }}" @if (App\Enum\GenderType::FEMALE->value == $user->gender) selected @endif>
                            {{ __('Female') }}
                        </option>
                    </select>
                    <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="genderMessage"></span>
                </div>
            </div>

            <!-- Preferred Language - CARD STYLE -->
            <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                <label class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-language text-white"></i>
                    </div>
                    <span class="text-base font-black text-black">{{ __('Preferred Language') }} <span class="text-red-500">*</span></span>
                </label>
                <select
                    name="preferred_language"
                    class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-gray-400 bg-no-repeat bg-[position:right_1rem_center] rtl:!bg-[position:1rem_center]">
                    <option value="" disabled selected>
                        {{ __('Select your preferred language') }}
                    </option>
                    <option value="english" @if ($user->preferred_language == 'english') selected @endif>
                        {{ __('English') }}
                    </option>
                    <option value="arabic" @if ($user->preferred_language == 'arabic') selected @endif>
                        {{ __('Arabic') }}
                    </option>
                </select>
                <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="preferred_languageMessage"></span>
            </div>

            <!-- About You - CARD STYLE -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- About You (Arabic) -->
                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                    <label class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-info-circle text-white"></i>
                        </div>
                        <span class="text-base font-black text-black">{{ __('About You (Arabic)') }}</span>
                    </label>
                    <textarea
                        name="about_you_ar"
                        placeholder="{{ __('Tell us about yourself') }}"
                        maxlength="500"
                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400"
                        rows="4">{{ $user->about_you_ar }}</textarea>
                    <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="about_arMessage"></span>
                </div>

                <!-- About You (English) -->
                <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300">
                    <label class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-info-circle text-white"></i>
                        </div>
                        <span class="text-base font-black text-black">{{ __('About You (English)') }}</span>
                    </label>
                    <textarea
                        name="about_you"
                        placeholder="{{ __('Tell us about yourself') }}"
                        maxlength="500"
                        class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400"
                        rows="4">{{ $user->about_you }}</textarea>
                    <span class="text-red-500 text-sm font-bold invalid-feedback mt-2 block" id="about_arMessage"></span>
                </div>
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