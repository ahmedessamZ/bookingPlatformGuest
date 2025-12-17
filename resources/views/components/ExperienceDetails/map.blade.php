<div class="bg-white">
    <div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 py-8 mt-6">
        <div
            class="bg-white rounded-3xl border-1 border-gray-200 py-6 px-2 sm:p-10 p-8 flex flex-col items-left justify-left">
            <h2 class="text-2xl font-semibold text-left mb-6">{{ __('Activity\'s Location') }}</h2>
            <div class="w-full bg-white p-0 ">
                <div id="map" class="map rounded-2xl shadow-sm w-full" data-map="{{ json_encode(['lat' => $experience['lat'], 'lng' => $experience['long']]) }}"></div>
            </div>
        </div>
    </div>
</div>
