<div class="flex items-center justify-center ">
    <div class="w-full max-w-md p-6 bg-white rounded-lg shadow-xs">
        <!-- Header with Close Button -->
        <div class="flex justify-between items-center mb-6">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                        </path>
                    </svg>
                </div>
                <span class="text-lg font-semibold">H2Home</span>
            </div>
            <button type="button" class="text-gray-400 hover:text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                </svg>
            </button>
        </div>

        <!-- Main Content -->
        <form id="loginForm" class="space-y-6">
            @csrf
            <div class="text-center">
                <h2 class="text-2xl font-semibold text-gray-900">Login or Sign Up</h2>
                <p class="mt-2 text-gray-600">Enter your Credentials to access your account</p>
            </div>

            <!-- Phone Input -->
            <div class="space-y-2">
                <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                <input type="tel" id="phone" name="phone"
                    class="w-full border-gray-300 rounded-md focus:ring-orange-500 focus:border-orange-500">
                <input type="hidden" name="country_code" id="country_code">
                <input type="hidden" name="full_number" id="full_number">
                @error('phone')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Continue Button -->
            <button type="submit"
                class="w-full py-3 bg-orange-500 text-white rounded-md hover:bg-orange-600 transition-colors">
                Continue
            </button>

            <!-- Divider -->
            <div class="relative">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-gray-300"></div>
                </div>
                <div class="relative flex justify-center text-sm">
                    <span class="px-2 bg-white text-gray-500">or</span>
                </div>
            </div>

            <!-- Social Login Buttons -->
            <div class="space-y-3">
                <button type="button"
                    class="w-full py-2 px-4 border border-gray-300 rounded-md flex items-center justify-center gap-2 hover:bg-gray-50 transition-colors">
                    <img src="{{ asset('images/google.svg') }}" alt="Google" class="w-5 h-5" />
                    Continue with Google
                </button>
                <button type="button"
                    class="w-full py-2 px-4 border border-gray-300 rounded-md flex items-center justify-center gap-2 hover:bg-gray-50 transition-colors">
                    <img src="{{ asset('images/facebook.svg') }}" alt="Facebook" class="w-5 h-5" />
                    Continue with Facebook
                </button>
                <button type="button"
                    class="w-full py-2 px-4 border border-gray-300 rounded-md flex items-center justify-center gap-2 hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                    Continue with Mail
                </button>
            </div>
        </form>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const phoneInputField = document.querySelector("#phone");

        if (!phoneInputField) return;

        const phoneInput = window.intlTelInput(phoneInputField, {
            initialCountry: "auto",
            separateDialCode: true,
            geoIpLookup: function(callback) {
                fetch('https://ipapi.co/json')
                    .then(res => res.json())
                    .then(data => callback(data.country_code))
                    .catch(() => callback('US'));
            }
        });

        // Handle form submission
        const form = document.getElementById('loginForm');
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const fullNumber = phoneInput.getNumber();
            const countryCode = phoneInput.getSelectedCountryData().dialCode;

            if (!phoneInput.isValidNumber()) {
                showError('Please enter a valid phone number');
                return;
            }

            fetch('/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    phone: fullNumber,
                    country_code: countryCode
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    showError(data.message || 'Login failed');
                }
            })
            .catch(error => {
                showError('An error occurred. Please try again.');
                console.error('Error:', error);
            });
        });

        function showError(message) {
            const errorDiv = document.getElementById('login-error') || document.createElement('div');
            errorDiv.id = 'login-error';
            errorDiv.className = 'mt-2 text-sm text-red-600';
            errorDiv.textContent = message;

            if (!document.getElementById('login-error')) {
                form.appendChild(errorDiv);
            }
        }
    });
</script>
