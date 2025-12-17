<section class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 mt-16">
    <div class="border-0 lg:border-1 lg:border-gray-200 rounded-3xl p-0 px-0 lg:p-8 lg:px-8">
        {{-- Header Section --}}
        <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between mb-6">
            <h2 class="text-2xl font-semibold mb-4 lg:mb-0">{{ __('Guests Reviews') }}</h2>
        </div>

        <div class="grid grid-cols-12 md:gap-4 lg:gap-8">
            {{-- Rating Summary Section --}}
            <div class="col-span-12 md:col-span-4">
                <div
                    class="flex flex-col items-center justify-between border-1 border-gray-200 p-4 lg:p-12 rounded-2xl h-full">
                    {{-- Rating Display --}}
                    @if(count($reviews))
                    <div class="w-full mb-12">
                        <div class="text-center bg-primary p-4 rounded-xl">
                            <div class="text-3xl text-bold text-white">{{ $experience['rate'] }}</div>
                            <p class="text-md text-white">{{ __('out of 5') }}</p>
                            <p class="text-white text-sm">({{ $experience['reviews_count'] }} {{ __('Reviews') }})</p>
                            <div class="flex justify-center align-center mt-2">
                                @for ($stars = 0; $stars < $experience['rate']; $stars++)
                                    <img src="{{ asset('images/star1.svg') }}" alt="star" class="w-4 h-4">
                                    @endfor
                            </div>
                        </div>
                    </div>
                    @endif

                    {{-- Action Button --}}
                    <div class="w-full flex items-center justify-center">
                        @if (!authUser())
                        <a href="#"
                            class="bg-primary text-white text-center w-full py-2 rounded-lg font-semibold login-btn">
                            {{ __('Login to add you review') }}
                        </a>
                        @else
                        <a href="#"
                            class="bg-primary text-white text-center w-full py-2 rounded-lg font-semibold add-review-btn">
                            {{ __('Add Your Review') }}
                        </a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Reviews List Section --}}
            <div class="col-span-12 md:col-span-8">
                <div class="bg-white p-6 rounded-xl border-1 border-gray-200 h-full">
                    @if(count($reviews))
                    <div
                        class="space-y-4 overflow-y-auto overflow-x-hidden max-h-[525px] scrollbar-thin scrollbar-thumb-primary scrollbar-track-primary custom-scrollbar">
                        @foreach ($reviews as $review)
                        <div class="bg-white p-6 rounded-xl border-1 border-gray-200 mb-4">
                            {{-- Review Header --}}
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div
                                        class="bg-white rounded-full w-14 h-14 flex items-center justify-center text-lg font-bold text-primary border-1 border-primary">
                                        {{ strtoupper(substr($review['name'], 0, 2)) }}
                                    </div>
                                    <div>
                                        <h4 class="text-md font-semibold">{{ $review['name'] }}</h4>
                                        <div class="flex space-x-1 mt-1">
                                            @for ($i = 0; $i < $review['rate']; $i++)
                                                <img src="{{ asset('images/star1.svg') }}" alt="star" class="w-4 h-4">
                                                @endfor
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500">{{ $review['date'] }}</p>
                            </div>

                            {{-- Review Content --}}
                            <p class="text-gray-700 mt-2">{{ $review['description'] }}</p>

                            {{-- Review Images --}}
                            @if(count($review['images']))
                                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 mt-4">
                                    @foreach ($review['images'] as $key => $reviewImg)
                                    <div class="relative group overflow-hidden rounded-xl">
                                        <img src="{{ $reviewImg['path'] }}" alt="Review Image"
                                            class="w-full h-48 object-cover rounded-xl transition-transform duration-300 hover:scale-105 cursor-pointer"
                                            onclick="openReviewPopup({{ $key }}, '{{ json_encode($review['images']) }}')" />
                                    </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="flex flex-col items-center justify-center h-100">
                        <img src="{{ asset('images/no-data-found.svg') }}" class="h-52" alt="">
                        <span class="font-medium text-lg text-gray-500 mt-4">{{ __('No reviews yet') }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Review Images Popup -->
<div id="review-gallery-popup" class="fixed inset-0 hidden bg-dark flex items-center justify-center z-50">
    <div class="relative w-full max-w-7xl mx-auto px-4">
        <div class="relative flex justify-center items-center h-full">
            <img id="review-popup-image" src="" alt="Review Image"
                class="max-w-4xl h-[60vh] object-contain rounded-lg" />

            <!-- Navigation Arrows -->
            <button onclick="prevReviewImage()"
                class="absolute rtl:right-4 rtl:md:right-8 ltr:left-4 ltr:md:left-8 top-1/2 -translate-y-1/2 text-white text-4xl px-2 py-2 rounded-3xl shadow-lg border focus:outline-hidden z-10 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    class="w-6 h-6 rtl:rotate-180">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </button>
            <button onclick="nextReviewImage()"
                class="absolute rtl:left-4 rtl:md:left-8 ltr:right-4 ltr:md:right-8 top-1/2 -translate-y-1/2 text-white text-4xl px-2 py-2 rounded-3xl shadow-lg border focus:outline-hidden z-10 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    class="w-6 h-6 rtl:rotate-180">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>
            <div id="review-image-counter"
                class="absolute bottom-0 left-1/2 transform -translate-x-1/2 text-white font-semibold text-md bg-black bg-opacity-50 rounded-lg px-3 py-1">
            </div>
        </div>

        <!-- Thumbnail Slider -->
        <div id="review-thumbnail-slider" class="flex gap-3 mt-5 justify-center">
        </div>

        <!-- Close Button -->
        <button onclick="closeReviewPopup()"
            class="fixed top-4 right-4 text-black text-3xl font-bold bg-white rounded-lg shadow-md z-50 px-2 py-0 cursor-pointer">&times;</button>
    </div>
</div>

<div id="review-modal"
    class="fixed inset-0 bg-primary/80 flex items-center justify-center z-50 transition-all duration-300 hidden">
    <div class="bg-white p-6 rounded-2xl w-[90%] max-w-[480px] relative transform transition-all duration-300 scale-75">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <img src="{{ asset('images/logo-icon.png') }}" alt="Logo" class="w-5">
            <button id="close-review-modal" class="text-gray-500 hover:text-gray-700 cursor-pointer">
                <img src="{{ asset('images/close-btn.svg') }}" alt="close button" class="w-12 h-12">
            </button>
        </div>

        <!-- Main Content -->
        <form class="space-y-6 lg:px-8 px-4"
            x-data="addReviewFormHandler('{{ route('reviews.store', [$experience['id']]) }}')"
            x-on:submit.prevent="submitForm" action="{{ route('reviews.store', [$experience['id']]) }}" method="POST">
            @csrf
            <div class="text-center">
                <h2 class="text-primary text-2xl font-semibold text-center mb-2 mt-8">
                    {{ __('Add you review') }}
                </h2>
            </div>

            <!-- Add star rating selection field -->
            <!-- Rating -->
            <div class="flex flex-row-reverse justify-center items-center">
                <input id="hs-ratings-readonly-1" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="rate" value="5">
                <label for="hs-ratings-readonly-1" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none">
                    <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                    </svg>
                </label>
                <input id="hs-ratings-readonly-2" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="rate" value="4">
                <label for="hs-ratings-readonly-2" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none">
                    <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                    </svg>
                </label>
                <input id="hs-ratings-readonly-3" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="rate" value="3">
                <label for="hs-ratings-readonly-3" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none">
                    <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                    </svg>
                </label>
                <input id="hs-ratings-readonly-4" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="rate" value="2">
                <label for="hs-ratings-readonly-4" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none">
                    <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                    </svg>
                </label>
                <input id="hs-ratings-readonly-5" type="radio" class="peer -ms-5 size-5 bg-transparent border-0 text-transparent cursor-pointer appearance-none checked:bg-none focus:bg-none focus:ring-0 focus:ring-offset-0" name="rate" value="1">
                <label for="hs-ratings-readonly-5" class="peer-checked:text-yellow-400 text-gray-300 pointer-events-none">
                    <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.282.95l-3.522 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"></path>
                    </svg>
                </label>
            </div>
            <!-- End Rating -->

            <!-- Review Input -->
            <div class="space-y-2">
                <label class="block text-md font-semibold text-black">
                    {{ __('Review') }}
                </label>
                <textarea name="review" rows="4" placeholder=""
                    class="w-full border-gray-300 rounded-md focus:outline-hidden focus:ring-0 focus:border-gray-300 text-left resize-none"></textarea>
                <div class="text-red-500 text-sm invalid-feedback" id="reviewMessage"></div>
            </div>

            <div class="space-y-2 mb-5">
                <label for="review_images" class="block text-md font-semibold text-black">
                    {{ __('Add Photos') }}
                </label>
                <div class="relative">
                    <input type="file" id="review_images" name="images[]" multiple accept="image/*" class="block w-full text-sm text-gray-500
                file:mr-4 file:py-2 file:px-4
                file:rounded-md file:border-0
                file:text-sm file:font-semibold
                file:bg-primary file:text-white
                hover:file:bg-primary/80
                cursor-pointer border border-gray-300 rounded-md" onchange="validateImages(this)" />
                </div>
                <div class="flex flex-wrap gap-2 mt-2" id="imagePreview"></div>
                <p class="text-sm text-gray-500">{{ __('Upload up to 5 images (PNG, JPG, JPEG - Max 10MB each)') }}</p>
                <div class="text-red-500 text-sm invalid-feedback" id="imageMessage"></div>
            </div>

            <div class="error-container text-red-500 mt-1 text-center" x-show="errorMessage" x-text="errorMessage">
            </div>

            <div class="success-container text-center mt-1 text-green-500" x-show="successMessage"
                x-text="successMessage"></div>

            <!-- Continue Button -->
            <button type="submit"
                class="w-full py-3 bg-primary text-white rounded-md hover:bg-primary/80 transition-colors">
                <span x-show="!loading"> {{ __('Submit') }} </span>
                <div x-show="loading"
                    class="animate-spin inline-block size-6 border-[2px] border-current border-t-transparent text-white rounded-full"
                    role="status" aria-label="loading">
                    <span class="sr-only">{{ __('Loading...') }}</span>
                </div>
            </button>

        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const phoneNumber = urlParams.get('phoneNumber');
        const showReview = urlParams.get('review');

        // Check if we should open the modal by default based on URL parameters
        if (phoneNumber && showReview === 'true') {
            // Use setTimeout to ensure the DOM is fully loaded
            setTimeout(() => {
                // Open the review modal using the existing functionality
                const reviewModal = document.getElementById("review-modal");
                reviewModal.classList.remove("hidden");
                setTimeout(() => {
                    reviewModal.classList.add("opacity-100");
                    reviewModal
                        .querySelector(".bg-white")
                        .classList.remove("scale-75");
                    reviewModal
                        .querySelector(".bg-white")
                        .classList.add("scale-100");
                }, 10);
            }, 100);
        }
    });

    const addReviewBtn = document.querySelector(".add-review-btn");
    const reviewModal = document.getElementById("review-modal");
    const closeReviewModal = document.getElementById("close-review-modal");
    let selectedFiles = [];

    // Get URL parameters
    addReviewBtn?.addEventListener("click", function(e) {
        e.preventDefault();
        reviewModal.classList.remove("hidden");
        setTimeout(() => {
            reviewModal.classList.add("opacity-100");
            reviewModal
                .querySelector(".bg-white")
                .classList.remove("scale-75");
            reviewModal
                .querySelector(".bg-white")
                .classList.add("scale-100");
        }, 10);
    });

    closeReviewModal?.addEventListener("click", function() {
        reviewModal.classList.remove("opacity-100");
        reviewModal
            .querySelector(".bg-white")
            .classList.remove("scale-100");
        reviewModal.querySelector(".bg-white").classList.add("scale-75");
        setTimeout(() => {
            reviewModal.classList.add("hidden");
        }, 300);
    });

    function validateImages(input) {
        const maxFiles = 5;
        const maxSize = 10 * 1024 * 1024; // 10MB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        const files = Array.from(input.files);
        const imageMessage = document.getElementById('imageMessage');
        const imagePreview = document.getElementById('imagePreview');

        imageMessage.textContent = '';
        imagePreview.innerHTML = '';
        selectedFiles = [];

        if (files.length > maxFiles) {
            imageMessage.textContent = '{{ __("Max images allowed", ["count" => 5]) }}';
            input.value = '';
            return;
        }

        let hasError = false;
        files.forEach(file => {
            if (!allowedTypes.includes(file.type)) {
                imageMessage.textContent = '{{ __("Only PNG, JPG and JPEG images are allowed") }}';
                hasError = true;
            }
            if (file.size > maxSize) {
                imageMessage.textContent = '{{ __("Each image must be less than 10MB") }}';
                hasError = true;
            }
        });

        if (hasError) {
            input.value = '';
            return;
        }

        // Show previews and add files to selectedFiles array
        files.forEach((file, index) => {
            selectedFiles.push(file);
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'relative';
                div.innerHTML = `
                <img src="${e.target.result}" class="w-20 h-20 object-cover rounded-lg"/>
                <button type="button" onclick="removeImage(${index}, this)" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center">×</button>
            `;
                imagePreview.appendChild(div);
            }
            reader.readAsDataURL(file);
        });

        updateFileInput();
    }

    function removeImage(index, button) {
        selectedFiles.splice(index, 1);
        const div = button.parentElement;
        div.remove();

        // Reset file input if all previews are removed
        const imagePreview = document.getElementById('imagePreview');
        if (imagePreview.children.length === 0) {
            document.getElementById('review_images').value = '';
        }

        updateFileInput();
    }

    function updateFileInput() {
        const dataTransfer = new DataTransfer();
        selectedFiles.forEach(file => {
            dataTransfer.items.add(file);
        });
        document.getElementById('review_images').files = dataTransfer.files;
    }

    let reviewGallaries = [];
    let currentReviewIndex = 0;

    function openReviewPopup(index, images) {
        // Parse the JSON string of images
        reviewGallaries = JSON.parse(images);

        // Set current index directly from clicked image
        currentReviewIndex = index;

        // Show popup
        document.getElementById("review-gallery-popup").classList.remove("hidden");

        // Update the main image in the popup
        updateReviewImage();

        // Generate thumbnails
        generateReviewThumbnails();
    }

    function closeReviewPopup() {
        document.getElementById("review-gallery-popup").classList.add("hidden");
    }

    function prevReviewImage() {
        currentReviewIndex = (currentReviewIndex > 0) ? currentReviewIndex - 1 : reviewGallaries.length - 1;
        updateReviewImage();
    }

    function nextReviewImage() {
        currentReviewIndex = (currentReviewIndex < reviewGallaries.length - 1) ? currentReviewIndex + 1 : 0;
        updateReviewImage();
    }

    function updateReviewImage() {

        let popupImage = document.getElementById("review-popup-image");
        popupImage.src = reviewGallaries[currentReviewIndex]['path_thumbnail'];

        // Update counter text
        let counter = document.getElementById("review-image-counter");
        counter.innerText = `${currentReviewIndex + 1} / ${reviewGallaries.length}`;

        // Update thumbnails
        updateReviewThumbnailStates();
    }

    function generateReviewThumbnails() {
        const thumbnailContainer = document.getElementById("review-thumbnail-slider");
        thumbnailContainer.innerHTML = '';

        reviewGallaries.slice(0, 10).forEach((image, index) => {
            const thumbnailDiv = document.createElement('div');
            thumbnailDiv.className = 'relative thumbnail-reviews';
            thumbnailDiv.innerHTML = `
            <img src="${image['path_thumbnail']}" alt="Thumbnail"
                class="thumbnail w-[150px] h-[120px] object-fill rounded-lg cursor-pointer"
                onclick="changeReviewPopupImage(${index})" />
            <div class="overlay absolute inset-0 bg-black opacity-50 rounded-xl ${index === currentReviewIndex ? 'hidden' : ''}"></div>
        `;
            thumbnailContainer.appendChild(thumbnailDiv);
        });
    }

    function updateReviewThumbnailStates() {
        const thumbnails = document.querySelectorAll('#review-thumbnail-slider .thumbnail-reviews');
        thumbnails.forEach((thumbnail, index) => {
            const overlay = thumbnail.querySelector('.overlay');
            if (index === currentReviewIndex) {
                overlay.classList.add('hidden');
            } else {
                overlay.classList.remove('hidden');
            }
        });
    }

    function changeReviewPopupImage(index) {
        currentReviewIndex = index;
        updateReviewImage();
    }
</script>