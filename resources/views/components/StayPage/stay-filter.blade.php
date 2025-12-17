<div class="experience-tab mt-40">
    <div class="relative">
        <!-- Custom Tab Section -->
        <div class="flex flex-col items-start justify-start ps-20 z-20">
            <div class="px-5 sm:px-5 md:px-5 lg:px-24 xl:px-24">
                <div
                    class="flex items-start justify-start bg-white rounded-tl-xl rounded-tr-xl rounded-b-none w-80 space-x-4  transition-500">
                    <button
                        class="px-6 py-4 text-tabs font-semibold rounded-tl-xl rounded-tr-xl cursor-pointer transition-500 bg-primary text-white">
                        {{ __('Stay') }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter Component -->
        <div class="mt-0">
            <x-general.filter :show-tabs="false" :cities_with_stays="$cities_with_stays" :categories="$categories" :padding="false" :top-padding="false"
                :default-date="$defaultDate" default-tab="stay" />
        </div>
    </div>
</div>