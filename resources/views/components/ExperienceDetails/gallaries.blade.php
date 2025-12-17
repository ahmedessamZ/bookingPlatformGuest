<!-- Main Gallery Section -->
<div id="gallery-component" class="experience-details px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62">
    <div class="flex flex-wrap gap-3 pt-36">
        <!-- Desktop View (4 gallaries max) -->
        <div class="flex-1 w-[57.6%] hidden md:block">
            <div class="relative">
                @if (isset($images[0]))
                    @if (str_contains($images[0]['path'], '.mp4') || str_contains($images[0]['path'], '.webm') || str_contains($images[0]['path'], '.mov'))
                        <video src="{{ $images[0]['path'] }}" 
                            class="w-full h-[556px] object-contain cursor-pointer rounded-s-[20px] protected-img"
                            onclick="openPopup(this, 0)">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <img src="{{ $images[0]['path'] ?? asset('images/placeholder.png') }}" alt="Main Image"
                            class="w-full h-[556px] object-cover cursor-pointer rounded-s-[20px] protected-img"
                            onclick="openPopup(this, 0)" />
                    @endif
                @else
                    <img src="{{ asset('images/placeholder.png') }}" alt="Main Image"
                        class="w-full h-[556px] object-cover cursor-pointer rounded-s-[20px] protected-img"
                        onclick="openPopup(this, 0)" />
                @endif

                <button
                    class="absolute bottom-4 p-3 ms-2 bg-white text-primary rounded-lg shadow-lg flex items-center cursor-pointer gap-2"
                    onclick="openPopup(this, 0)">
                    <img src="{{ asset('images/camera.svg') }}" alt="Icon" class="w-6 h-6" />
                    {{ __('See All Photos') }}
                </button>
            </div>
        </div>
        <!-- Gallery Thumbnails (4 galleries for Desktop View) -->
        <div class="flex flex-col gap-2 w-[42.3%] h-[605px] justify-between hidden md:block relative">
            @if (isset($images[1]))
                @if (str_contains($images[1]['path'], '.mp4') || str_contains($images[1]['path'], '.webm') || str_contains($images[1]['path'], '.mov'))
                    <div class="relative">
                        <video src="{{ $images[1]['path'] }}" 
                            class="thumbnail w-full h-[calc(50%)] object-contain cursor-pointer rounded-e-[20px] protected-img"
                            onclick="openPopup(this, 1)">
                        </video>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <svg class="w-12 h-12 text-white bg-black bg-opacity-50 rounded-full p-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8 5v10l7-5-7-5z"/>
                            </svg>
                        </div>
                    </div>
                @else
                    <img src="{{ $images[1]['path_thumbnail'] ?? asset('images/placeholder.png') }}" alt="Thumbnail Large"
                        class="thumbnail w-full h-[calc(50%)] object-cover cursor-pointer rounded-e-[20px] protected-img"
                        onclick="openPopup(this, 1)" />
                @endif
            @else
                <img src="{{ asset('images/placeholder.png') }}" alt="Thumbnail Large"
                    class="thumbnail w-full h-[calc(50%)] object-cover cursor-pointer rounded-e-[20px] protected-img"
                    onclick="openPopup(this, 1)" />
            @endif
            
            <div class="flex w-full h-[calc(40%)] gap-3 mt-3">
                @if (isset($images[2]))
                    @if (str_contains($images[2]['path'], '.mp4') || str_contains($images[2]['path'], '.webm') || str_contains($images[2]['path'], '.mov'))
                        <div class="relative w-[calc(50%-0.375rem)]">
                            <video src="{{ $images[2]['path'] }}" 
                                class="thumbnail w-full h-full object-cover cursor-pointer protected-img"
                                onclick="openPopup(this, 2)">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <svg class="w-8 h-8 text-white bg-black bg-opacity-50 rounded-full p-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 5v10l7-5-7-5z"/>
                                </svg>
                            </div>
                        </div>
                    @else
                        <img src="{{ $images[2]['path_thumbnail'] ?? asset('images/placeholder.png') }}" alt="Thumbnail Small 1"
                            class="thumbnail w-[calc(50%-0.375rem)] h-full object-cover cursor-pointer protected-img"
                            onclick="openPopup(this, 2)" />
                    @endif
                @else
                    <img src="{{ asset('images/placeholder.png') }}" alt="Thumbnail Small 1"
                        class="thumbnail w-[calc(50%-0.375rem)] h-full object-cover cursor-pointer protected-img"
                        onclick="openPopup(this, 2)" />
                @endif
                
                @if (isset($images[3]))
                    @if (str_contains($images[3]['path'], '.mp4') || str_contains($images[3]['path'], '.webm') || str_contains($images[3]['path'], '.mov'))
                        <div class="relative w-[calc(50%-0.375rem)]">
                            <video src="{{ $images[3]['path'] }}" 
                                class="thumbnail w-full h-full object-contain rounded-e-[20px] cursor-pointer protected-img"
                                onclick="openPopup(this, 3)">
                            </video>
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <svg class="w-8 h-8 text-white bg-black bg-opacity-50 rounded-full p-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 5v10l7-5-7-5z"/>
                                </svg>
                            </div>
                        </div>
                    @else
                        <img src="{{ $images[3]['path_thumbnail'] ?? asset('images/placeholder.png') }}" alt="Thumbnail Small 2"
                            class="thumbnail w-[calc(50%-0.375rem)] h-full object-cover rounded-e-[20px] cursor-pointer protected-img"
                            onclick="openPopup(this, 3)" />
                    @endif
                @else
                    <img src="{{ asset('images/placeholder.png') }}" alt="Thumbnail Small 2"
                        class="thumbnail w-[calc(50%-0.375rem)] h-full object-cover rounded-e-[20px] cursor-pointer protected-img"
                        onclick="openPopup(this, 3)" />
                @endif
            </div>
        </div>

<!-- Mobile View (All galleries) -->
<div class="w-full md:hidden pt-[7%]">
    <div class="flex gap-2 overflow-x-auto mb-4">
        @if (!empty($images) && count($images) > 0)
            <!-- Loop over all galleries -->
            @foreach ($images as $index => $image)
                @if (str_contains($image['path'], '.mp4') || str_contains($image['path'], '.webm') || str_contains($image['path'], '.mov'))
                    <div class="relative">
                        <video src="{{ $image['path'] }}" 
                            class="thumbnail w-[250px] h-[250px] object-contain rounded-xl cursor-pointer protected-img"
                            onclick="openPopup(this, {{ $index }})">
                        </video>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <svg class="w-12 h-12 text-white bg-black bg-opacity-50 rounded-full p-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M8 5v10l7-5-7-5z"/>
                            </svg>
                        </div>
                    </div>
                @else
                    <img src="{{ $image['path_thumbnail'] ?? asset('images/placeholder.png') }}" alt="Image"
                        class="thumbnail w-[250px] h-[250px] object-cover rounded-xl cursor-pointer protected-img"
                        onclick="openPopup(this, {{ $index }})" />
                @endif
            @endforeach
        @else
            <!-- Show placeholder if no images -->
            <img src="{{ asset('images/placeholder.png') }}" alt="Placeholder"
                class="thumbnail w-auto h-auto object-cover rounded-xl protected-img" />
        @endif
    </div>
</div>
        
        <!-- Popup -->
        <div id="gallery-popup"
            class="experience-details fixed inset-0 hidden bg-dark flex items-center justify-center z-50">
            <div class="relative w-full max-w-7xl mx-auto px-4">
                <div class="relative flex justify-center items-center h-full">
                    <!-- Main popup media container -->
                    <div id="popup-media-container" class="max-w-4xl h-[60vh] rounded-lg cursor-pointer" onclick="nextImage()">
                        <img id="popup-image" src="{{ $images[0]['path'] ?? asset('images/placeholder.png') }}"
                            alt="Main Image" class="w-full h-full object-cover rounded-lg protected-img hidden" />
                        <video id="popup-video" class="w-full h-full object-contain rounded-lg protected-img hidden" 
                            controls >
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    
                    <!-- Navigation Arrows -->
                    <button onclick="prevImage()"
                        class="absolute start-4 md:start-8 top-1/2 -translate-y-1/2 text-white text-4xl px-2 py-2 rounded-3xl shadow-lg border focus:outline-hidden z-10 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="w-6 h-6 rtl:rotate-180">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button onclick="nextImage()"
                        class="absolute end-4 md:end-8 top-1/2 -translate-y-1/2 text-white text-4xl px-2 py-2 rounded-3xl shadow-lg border focus:outline-hidden z-10 cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                            class="w-6 h-6 rtl:rotate-180">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                    <div id="image-counter"
                        class="absolute bottom-0 left-1/2 transform -translate-x-1/2 text-white font-semibold text-md bg-black bg-opacity-50 rounded-lg px-3 py-1">
                    </div>
                </div>

                <!-- Thumbnail Slider -->
                <div id="thumbnail-slider-gallery" class="flex gap-3 mt-5 justify-center">
                    @foreach ($images as $index => $image)
                    <!-- Show only 10 images initially -->
                    @if ($index < 10)
                        <div class="relative thumbnail-gallaries">
                            @if (str_contains($image['path'], '.mp4') || str_contains($image['path'], '.webm') || str_contains($image['path'], '.mov'))
                                <div class="relative">
                                    <video src="{{ $image['path'] }}" 
                                        class="thumbnail w-[150px] h-[120px] object-contain rounded-lg cursor-pointer protected-img"
                                        onclick="changePopupImage({{ $index }})">
                                    </video>
                                    <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                        <svg class="w-8 h-8 text-white bg-black bg-opacity-50 rounded-full p-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M8 5v10l7-5-7-5z"/>
                                        </svg>
                                    </div>
                                </div>
                            @else
                                <img src="{{ $image['path_thumbnail'] ?? asset('images/placeholder.png') }}" alt="Thumbnail"
                                    class="thumbnail w-[150px] h-[120px] object-cover rounded-lg cursor-pointer protected-img"
                                    onclick="changePopupImage({{ $index }})" />
                            @endif
                            <!-- Overlay for non-active galleries -->
                            <div
                                class="overlay absolute inset-0 bg-black opacity-50 rounded-xl pointer-events-none hidden">
                            </div>
                        </div>
                    @endif
                    @endforeach
                </div>
                <!-- Close Button -->
                <button onclick="closePopup()"
                    class="fixed top-4 right-4 text-black text-3xl font-bold bg-white rounded-lg shadow-md z-50 px-2 py-0 cursor-pointer">
                    &times;
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Galleries
    let gallaries = @json($images);
    let currentIndex = 0;

    // Helper function to check if file is a video
    function isVideo(path) {
        return path && (path.includes('.mp4') || path.includes('.webm') || path.includes('.mov') || path.includes('.avi'));
    }

    function openPopup(element, index) {
        // Show popup
        document.getElementById("gallery-popup").classList.remove("hidden");
        currentIndex = index;
        // Update the main media in the popup
        updateImage();

        if (typeof window.protectPopupImages === 'function') {
            window.protectPopupImages();
        }
    }

    function closePopup() {
        document.getElementById("gallery-popup").classList.add("hidden");
        // Pause any playing video
        const video = document.getElementById("popup-video");
        if (video && !video.paused) {
            video.pause();
        }
    }

    function prevImage() {
        // Move to the previous image or loop to the last image
        currentIndex = (currentIndex > 0) ? currentIndex - 1 : gallaries.length - 1;
        updateImage();
    }

    function nextImage() {
        // Move to the next image or loop to the first image
        currentIndex = (currentIndex < gallaries.length - 1) ? currentIndex + 1 : 0;
        updateImage();
    }

    function updateImage() {
        const popupImage = document.getElementById("popup-image");
        const popupVideo = document.getElementById("popup-video");
        const currentMedia = gallaries[currentIndex];
        
        // Hide both elements first
        popupImage.classList.add("hidden");
        popupVideo.classList.add("hidden");
        
        if (isVideo(currentMedia.path)) {
            // Show video
            popupVideo.src = currentMedia.path;
            popupVideo.classList.remove("hidden");
            popupVideo.load(); // Reload the video
        } else {
            // Show image
            popupImage.src = currentMedia.path;
            popupImage.classList.remove("hidden");
        }
        
        document.getElementById("image-counter").innerText = `${currentIndex + 1} / ${gallaries.length}`;

        // Add right-click protection
        popupImage.addEventListener('contextmenu', (e) => {
            e.preventDefault();
        });
        popupVideo.addEventListener('contextmenu', (e) => {
            e.preventDefault();
        });

        // Update thumbnail overlays
        document.querySelectorAll('#thumbnail-slider-gallery .thumbnail-gallaries')
          .forEach((container, idx) => {
            const overlay = container.querySelector('.overlay');
            if (overlay) {
                overlay.classList.toggle('hidden', idx === currentIndex);
            }
        });
    }

    function changePopupImage(index) {
        currentIndex = index;
        updateImage();
    }

    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        const popup = document.getElementById("gallery-popup");
        if (!popup.classList.contains('hidden')) {
            if (e.key === 'ArrowLeft') {
                prevImage();
            } else if (e.key === 'ArrowRight') {
                nextImage();
            } else if (e.key === 'Escape') {
                closePopup();
            }
        }
    });
</script>