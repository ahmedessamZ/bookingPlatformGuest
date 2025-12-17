<div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 mt-40">
    <!-- Header -->
    <x-general.section-heading :title="$mediaData['header']['title']" :description="$mediaData['header']['description']" />

    <!-- Main Grid Container -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 mt-12 mb-8">
        <!-- Left Column -->
        <div class="lg:col-span-5 space-y-4">
            <!-- Main Video -->
            <div class="relative rounded-xl overflow-hidden">
                <div class="relative">
                    <label for="videoModalTrigger" class="absolute inset-0 flex items-center justify-center video-button"
                        onclick="openModal('{{ $videoData[0]['video_url'] }}')">
                        <div class="bg-white/80 rounded-full p-3 cursor-pointer flex items-center justify-center">
                            <img src="{{ asset('images/videobutton.svg') }}" alt="video button" class="w-5 h-5">
                        </div>
                    </label>
                    <img src="{{ asset($videoData[0]['src']) }}" alt="Featured video"
                        class="w-full h-full object-cover">
                    <div class="absolute bottom-4 left-4">
                        <img src="{{ asset($videoData[0]['channel']) }}" alt="Channel logo" class="h-20">
                    </div>
                </div>
                <div class="mt-3">
                    <p class="text-md text-primary font-semibold mb-3">{{ $videoData[0]['date'] }}</p>
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-lg font-semibold text-black">{{ $videoData[0]['title'] }}</h3>
                        <img src="{{ asset('images/arrowR.svg') }}" alt="Right Image" class="h-4 w-auto">
                    </div>
                    <p class="text-black text-md">{{ $videoData[0]['description'] }}</p>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="lg:col-span-7 space-y-4">
            @foreach ($videoData as $index => $video)
            @if ($index > 0)
            <div class="bg-white rounded-xl overflow-hidden mb-8">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <!-- Video Thumbnail -->
                    <div class="sm:col-span-1 lg:col-span-2 relative">
                        <div class="bg-gray-200 relative rounded-xl overflow-hidden">
                            <label for="videoModalTrigger" onclick="openModal('{{ $video['video_url'] }}')"
                                class="absolute inset-0 flex items-center justify-center video-button">
                                <div
                                    class="bg-white/80 rounded-full p-3 cursor-pointer flex items-center justify-center">
                                    <img src="{{ asset('images/videobutton.svg') }}" alt="video button"
                                        class="w-5 h-5">
                                </div>
                            </label>
                            <img src="{{ asset($video['src']) }}" alt="Video"
                                class="w-full h-full object-cover">
                            <div class="absolute bottom-2 left-2">
                                <img src="{{ asset($video['channel']) }}" alt="Channel logo" class="h-12">
                            </div>
                        </div>
                    </div>
                    <!-- Video Details -->
                    <div class="sm:col-span-1 lg:col-span-3 flex flex-col justify-center">
                        <p class="text-md text-primary font-semibold mb-3">{{ $video['date'] }}</p>
                        <h3 class="text-md font-semibold text-black mb-3">{{ $video['title'] }}</h3>
                        <p class="text-gray-600 text-md mt-1">{{ $video['description'] }}</p>
                    </div>
                </div>
            </div>
            @endif
            @endforeach

            <!-- Latest News Section -->
            <div class="latest-news">
                <div class="bg-white overflow-hidden mt-2">
                    <div class="bg-primary rounded-lg p-3">
                        <h3 class="text-white text-md">Latest News</h3>
                    </div>
                    <div class="news-items mt-8">
                        @foreach ($latestNews as $news)
                        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-8">
                            <div class="flex justify-center items-center w-1/12 sm:w-1/8">
                                <div class="bg-gray-100 w-full flex justify-center items-center">
                                    <p class="text-center text-gray-600 p-2">News</p>
                                </div>
                            </div>
                            <div class="flex justify-center items-center w-full sm:w-7/8">
                                <p class="text-md text-black font-semibold">{{ $news['description'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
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