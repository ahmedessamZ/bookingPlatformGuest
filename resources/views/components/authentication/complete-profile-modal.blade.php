<div id="complete-profile-modal"
    class="hidden fixed inset-0 bg-gradient-to-br from-black/90 via-primary/80 to-reviews/80 backdrop-blur-sm flex items-center justify-center z-50 opacity-0 transition-all duration-300">
    <div
        class="bg-white p-10 lg:p-12 rounded-3xl w-[90%] max-w-[700px] max-h-[90vh] overflow-y-auto relative transform transition-all duration-300 scale-75 shadow-2xl border-2 border-primary/20 scrollbar-thin scrollbar-thumb-primary scrollbar-track-primary custom-scrollbar">

        <!-- DRAMATIC GRADIENT HEADER -->
        <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-r from-primary via-reviews to-yellow rounded-t-3xl -z-10"></div>

        <!-- Header with HUGE Logo and Close Button -->
        <div class="flex justify-between items-center mb-8">
            <img src="/images/logo-icon.png" alt="Logo" class="w-16 h-16 relative z-10">
            <button id="close-complete-profile" class="w-12 h-12 bg-white/20 backdrop-blur-sm hover:bg-white/30 rounded-2xl flex items-center justify-center transition-all duration-300 cursor-pointer">
                <img src="{{ asset('images/close-btn.svg') }}" alt="close button" class="w-6 h-6">
            </button>
        </div>

        <!-- Main Content -->
        <div class="px-2 lg:px-4">
            <!-- BIG HEADING -->
            <div class="text-center mb-10 mt-6">
                <h2 class="text-4xl lg:text-5xl font-black text-black mb-2">
                    <span class="bg-gradient-to-r from-primary to-reviews bg-clip-text text-transparent">
                        Complete Your Profile
                    </span>
                </h2>
            </div>

            <form id="completeProfileForm" onsubmit="return validateForm(event)">
                <div class="space-y-6">
                    <!-- Full Name - CARD STYLE -->
                    <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                        <label class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <span class="text-base font-black text-black">Full Name <span class="text-red-500">*</span></span>
                        </label>
                        <input type="text" name="fullName" placeholder="Enter your full name" required minlength="3"
                            class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400">
                        <span class="text-red-500 text-sm font-bold hidden error-message mt-2 block" id="fullNameError"></span>
                    </div>

                    <!-- Country - CARD STYLE -->
                    <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                        <label class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-globe text-white"></i>
                            </div>
                            <span class="text-base font-black text-black">Country <span class="text-red-500">*</span></span>
                        </label>
                        <input type="text" name="country" id="country-input" placeholder="Enter your country"
                            required
                            class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400">
                        <span class="text-red-500 text-sm font-bold hidden error-message mt-2 block" id="countryError"></span>
                    </div>

                    <!-- Gender - CARD STYLE -->
                    <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                        <label class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-venus-mars text-white"></i>
                            </div>
                            <span class="text-base font-black text-black">Gender <span class="text-red-500">*</span></span>
                        </label>
                        <select name="gender" required
                            class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-gray-400">
                            <option value="" disabled selected>Select your gender</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                        <span class="text-red-500 text-sm font-bold hidden error-message mt-2 block" id="genderError"></span>
                    </div>

                    <!-- Language - CARD STYLE -->
                    <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                        <label class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-language text-white"></i>
                            </div>
                            <span class="text-base font-black text-black">Preferred Language <span class="text-red-500">*</span></span>
                        </label>
                        <select name="language" required
                            class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 text-gray-400">
                            <option value="" disabled selected>Select your preferred language</option>
                            <option value="english">English</option>
                            <option value="arabic">Arabic</option>
                        </select>
                        <span class="text-red-500 text-sm font-bold hidden error-message mt-2 block" id="languageError"></span>
                    </div>

                    <!-- About You - CARD STYLE -->
                    <div class="bg-BackgroundType rounded-2xl p-6 border-2 border-transparent hover:border-primary transition-all duration-300 shadow-md">
                        <label class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-primary to-reviews rounded-xl flex items-center justify-center shadow-lg">
                                <i class="fas fa-info-circle text-white"></i>
                            </div>
                            <span class="text-base font-black text-black">About You</span>
                        </label>
                        <textarea name="about" placeholder="Tell us about yourself" maxlength="500"
                            class="w-full px-5 py-4 bg-white border-2 border-bordercard rounded-xl text-base font-medium focus:outline-hidden focus:ring-0 focus:border-primary transition-all duration-300 placeholder-gray-400"
                            rows="4"></textarea>
                        <span class="text-red-500 text-sm font-bold hidden error-message mt-2 block" id="aboutError"></span>
                    </div>

                    <!-- MASSIVE Save Button -->
                    <div>
                        <button type="submit"
                            class="bg-gradient-to-r from-primary via-reviews to-yellow text-white w-full py-6 text-xl font-black rounded-2xl hover:shadow-2xl hover:scale-105 transition-all duration-300 shadow-lg cursor-pointer">
                            <i class="fas fa-save me-2"></i>
                            Save Profile
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const completeProfileBtn = document.getElementById('complete-profile-btn');
        const completeProfileModal = document.getElementById('complete-profile-modal');
        const closeCompleteProfile = document.getElementById('close-complete-profile');
        const userMenu = document.getElementById('user-menu');

        // Show modal
        completeProfileBtn.addEventListener('click', function(e) {
            e.preventDefault();
            userMenu.classList.add('hidden');
            completeProfileModal.classList.remove('hidden');
            setTimeout(() => {
                completeProfileModal.classList.add('opacity-100');
                completeProfileModal.querySelector('.bg-white').classList.remove('scale-75');
                completeProfileModal.querySelector('.bg-white').classList.add('scale-100');
            }, 10);
        });

        // Close modal
        closeCompleteProfile.addEventListener('click', function() {
            completeProfileModal.classList.remove('opacity-100');
            completeProfileModal.querySelector('.bg-white').classList.remove('scale-100');
            completeProfileModal.querySelector('.bg-white').classList.add('scale-75');
            setTimeout(() => {
                completeProfileModal.classList.add('hidden');
            }, 300);
        });

        // Close when clicking outside
        completeProfileModal.addEventListener('click', function(e) {
            if (e.target === completeProfileModal) {
                closeCompleteProfile.click();
            }
        });
    });
</script>
