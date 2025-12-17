<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . $experience['title'])

    @section('meta-data')
        <meta name="description" content="{{ $experience['title'] }}">
        <link rel="canonical" href="{{ route('b2b.show', $experience['slug']) }}">
    @endsection

    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-32">

        <div class="flex justify-start my-5">
            <a href="{{ route('b2b.index') }}"
                class="border-2 text-customgray border-borderbutton px-8 py-3 rounded-full flex items-center hover:text-semibold hover:border-gray-400 transition duration-300">
                <img src="{{ asset('images/arrow_right.svg') }}" class="me-2 rotate-180 rtl:rotate-0" alt="arrow">
                {{ __('Back to B2b') }}
            </a>
        </div>
        <div class="relative w-full h-[600px] bg-primary/50 rounded-3xl overflow-hidden bg-cover bg-center"
            style="background-image: url('{{ $experience['cover']['path'] ?? asset('images/placeholder.png') }}');">
        </div>
        <div class="flex flex-col gap-3 justify-center items-center text-center mt-8 mb-2">
            <h1 class="text-lg lg:text-2xl font-bold">
                {{ $experience['title'] }}
            </h1>

            <span class="text-gray-500 text-md">
                {{ $experience['date'] }}
            </span>
        </div>

        <hr>
        <div class="mt-8 mb-2 rich-content">
            {!! $experience['content'] !!}
        </div>
        <!-- Send Request Button -->
        <div class="flex justify-center mt-8 mb-8">
            <button
                type="button"
                class="bg-primary text-white px-8 py-3 rounded-full hover:bg-primary/90 transition-colors cursor-pointer request-btn"
                data-slug="{{ $experience['slug'] }}"
                data-type="{{ $experience['type'] ?? 'Experience' }}">
                {{ __('Send Request') }}
            </button>
        </div>

    </div>

    <x-b2b.request-modal />

</x-layout.app-layout>