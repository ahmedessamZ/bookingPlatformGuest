<!-- B2B Request Modal -->
<div id="request-modal"
    class="fixed inset-0 bg-primary/80 items-center justify-center z-50 transition-all duration-300 hidden opacity-0"
    style="display: none;">
    <div class="bg-white p-6 rounded-2xl w-[90%] max-w-[480px] max-h-[90vh] overflow-y-auto relative transform transition-all duration-300 scale-75">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-5">
            <button id="close-request-modal" class="text-gray-500 hover:text-gray-700 cursor-pointer">
                <img src="{{ asset('images/close-btn.svg') }}" alt="close button" class="w-12 h-12">
            </button>
        </div>

        <!-- Main Content -->
        <form class="space-y-6 lg:px-8 px-4"
            x-data="b2bRequestFormHandler('{{ route('b2b.request.store') }}')"
            x-on:submit.prevent="submitForm"
            action="{{ route('b2b.request.store') }}" method="POST">
            @csrf
            <input type="hidden" id="requestType" name="requestType" value="">
            <input type="hidden" id="requestSlug" name="requestSlug" value="">

            <div class="text-center">
                <h2 class="text-primary text-2xl font-semibold text-center mb-2 mt-8">
                    {{ __('B2B Request') }}
                </h2>
            </div>

            <!-- Full Name Input -->
            <div class="space-y-2">
                <label class="block text-md font-semibold text-black">
                    {{ __('Full Name') }} <span class="text-red-500">*</span>
                </label>
                <input type="text" name="fullName"
                    class="w-full border-gray-300 rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-300"
                    placeholder="{{ __('Enter your full name') }}" required>
                <div class="text-red-500 text-sm invalid-feedback" id="fullNameMessage"></div>
            </div>

            <!-- Email Input -->
            <div class="space-y-2">
                <label class="block text-md font-semibold text-black">
                    {{ __('Email') }} <span class="text-red-500">*</span>
                </label>
                <input type="email" name="email"
                    class="w-full border-gray-300 rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-300"
                    placeholder="{{ __('Enter your email') }}" required>
                <div class="text-red-500 text-sm invalid-feedback" id="emailMessage"></div>
            </div>

            <!-- Number Input -->
            <div class="space-y-2">
                <label class="block text-md font-semibold text-black">
                    {{ __('Number') }} <span class="text-red-500">*</span>
                </label>
                <input type="tel" name="number"
                    class="w-full border-gray-300 rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-300"
                    placeholder="{{ __('Enter your number') }}" required>
                <div class="text-red-500 text-sm invalid-feedback" id="numberMessage"></div>
            </div>

            <!-- Date Input -->
            <div class="space-y-2">
                <label class="block text-md font-semibold text-black">
                    {{ __('Date') }}
                </label>
                <input type="date" name="date" id="dateInput"
                    class="w-full border-gray-300 rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-300">
                <div class="text-red-500 text-sm invalid-feedback" id="dateMessage"></div>
            </div>

            <!-- Requirements Input -->
            <div class="space-y-2">
                <label class="block text-md font-semibold text-black">
                    {{ __('Requirements') }}
                </label>
                <textarea name="requirements" rows="4"
                    class="w-full border-gray-300 rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-300 text-left resize-none"
                    placeholder="{{ __('Describe your requirements') }}"></textarea>
                <div class="text-red-500 text-sm invalid-feedback" id="requirementsMessage"></div>
            </div>

            <div class="error-container text-red-500 mt-1 text-center" x-show="errorMessage" x-text="errorMessage">
            </div>

            <div class="success-container text-center mt-1 text-green-500" x-show="successMessage"
                x-text="successMessage"></div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full py-3 bg-primary text-white rounded-full hover:bg-primary/80 transition-colors">
                <template x-if="!loading">
                    <span>{{ __('Send Request') }}</span>
                </template>
                <template x-if="loading">
                    <div class="animate-spin inline-block size-6 border-[2px] border-current border-t-transparent text-white rounded-full"
                        role="status" aria-label="loading">
                        <span class="sr-only">{{ __('Loading...') }}</span>
                    </div>
                </template>
            </button>
        </form>
    </div>
</div>

<script>
    const dateInput = document.getElementById('dateInput');
    const today = new Date().toISOString().split('T')[0];
    dateInput.min = today;

    document.addEventListener('DOMContentLoaded', function() {
        const requestModal = document.getElementById("request-modal");
        const closeRequestModal = document.getElementById("close-request-modal");

        // Handle request buttons click
        const requestButtons = document.querySelectorAll('.request-btn');

        requestButtons.forEach(button => {
            button.addEventListener("click", function() {
                // Get data directly from data attributes
                const slug = this.getAttribute('data-slug');
                const requestType = this.getAttribute('data-type');

                console.log('Button clicked:', {
                    slug: slug,
                    type: requestType
                });

                // Set the hidden fields
                document.getElementById('requestType').value = requestType;
                document.getElementById('requestSlug').value = slug;

                // Show the modal with animation
                requestModal.style.display = "flex";
                requestModal.classList.remove("hidden");
                setTimeout(() => {
                    requestModal.classList.add("opacity-100");
                    requestModal
                        .querySelector(".bg-white")
                        .classList.remove("scale-75");
                    requestModal
                        .querySelector(".bg-white")
                        .classList.add("scale-100");
                }, 10);
            });
        });

        // Close modal on close button click
        closeRequestModal?.addEventListener("click", function() {
            requestModal.classList.remove("opacity-100");
            requestModal
                .querySelector(".bg-white")
                .classList.remove("scale-100");
            requestModal
                .querySelector(".bg-white")
                .classList.add("scale-75");
            setTimeout(() => {
                requestModal.classList.add("hidden");
                requestModal.style.display = "none";
            }, 300);
        });

        // Close on click outside modal content
        requestModal?.addEventListener("click", function(e) {
            if (e.target === requestModal) {
                closeRequestModal.click();
            }
        });
    });
</script>