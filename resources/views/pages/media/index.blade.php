<x-layout.app-layout>

    @section('page-title', __('Media Page'))

    @section('meta-data')
    <meta name="description" content="Booking Media Page">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    @endsection

    <div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 mt-40">
        <!-- Header -->
        <x-general.section-heading
            title="{{ __('Our Media Moment') }}"
            description="{{ __('Booking in The News Lorem ipsum dolor sit amet consectetur. Vitae in adipiscing magna tortor amet velit leo vel!') }}" />

        <!-- Main Grid Container -->
        <div class="flex flex-wrap md:flex-nowrap items-start space-x-0 md:space-x-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-2 lg:gap-8">

                @foreach ($mediaServices as $mediaService)

                <div class="relative rounded-xl overflow-hidden">
                    <div class="relative">
                        <label for="videoModalTrigger" class="absolute inset-0 flex items-center justify-center video-button"
                            onclick='openModal("{{ $mediaService->video_url }}")'>
                            <div class="bg-white/80 rounded-full p-3 cursor-pointer flex items-center justify-center">
                                <img src="{{ asset('images/videobutton.svg') }}" alt="video button" class="w-5 h-5">
                            </div>
                        </label>
                        <img src="{{ $mediaService->getFirstMediaUrl('media_image') }}" alt="Featured video"
                            class="w-full h-full object-cover">
                        <div class="absolute bottom-4 left-4">
                            <img src="{{ $mediaService->getFirstMediaUrl('logo') }}" alt="Channel logo" class="h-20">
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="text-md text-primary font-semibold mb-3">
                            2023-09-12
                        </p>
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-lg font-semibold text-black line-clamp-1">
                                {{ getLocalizedKey($mediaService, 'title') }}
                            </h3>
                            <img src="{{ asset('images/arrowR.svg') }}" alt="Right Image" class="h-4 w-auto">
                        </div>
                        <p class="text-black text-md line-clamp-3">
                            {{ getLocalizedKey($mediaService, 'description') }}
                        </p>
                    </div>
                </div>

                @endforeach

            </div>
        </div>

        <!-- Video Popup Modal -->
        <div id="videoModal" class="hidden fixed inset-0 bg-primary/80 flex items-center justify-center z-50">
            <div class="bg-white p-3 rounded-xl w-11/12 md:w-3/4 lg:w-2/3 max-w-4xl mx-auto my-auto relative"
                style="top: 50%; transform: translateY(-50%);">
                <div class="flex justify-between items-center">
                    <h3 class="font-semibold text-xl">Our Media</h3>
                    <button onclick="closeModal()"
                        class="absolute -top-4 -right-4 bg-black w-8 h-8 rounded-lg flex items-center justify-center text-white cursor-pointer">
                        <span class="text-xl font-bold">×</span>
                    </button>
                </div>
                <iframe id="videoIframe" class="w-full aspect-video rounded-lg mt-4" frameborder="0" allow="autoplay;"
                    allowfullscreen></iframe>
            </div>
        </div>
    </div>




    <script>
        // To open the video in a modal (popup) when clicked
        function openModal(videoUrl) {
            const modal = document.getElementById('videoModal');
            const iframe = modal.querySelector('iframe');
            iframe.src = videoUrl;
            modal.style.display = 'block';
        }

        // To close the video modal
        function closeModal() {
            const modal = document.getElementById('videoModal');
            const iframe = modal.querySelector('iframe');
            iframe.src = '';
            modal.style.display = 'none';
        }
    </script>
</x-layout.app-layout>