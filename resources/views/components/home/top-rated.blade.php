<div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 py-4 lg:py-14">

    <x-general.section-heading :title="$sectionTitle" :description="$sectionDescription" />

    <div class="bg-white border-1 border-gray-200 py-8 px-2 sm:p-10 rounded-3xl">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach ($experiences as $experience)

            <x-experiences.experience-card :experience="$experience" />

            @endforeach
        </div>
        <div class="flex justify-center mt-12">
            <a href="{{ Mcamara\LaravelLocalization\Facades\LaravelLocalization::localizeUrl('/top-rated-experiences') }}"
                class="border-2 text-customgray border-borderbutton px-8 py-3 rounded-full flex items-center hover:text-semibold hover:border-gray-400 transition duration-300">
                {{ __('Show More') }}
                <img src="{{ asset('images/arrow_right.svg') }}" class="ms-2 rtl:rotate-180" alt="arrow">
            </a>
        </div>
    </div>
</div>