<x-layout.app-layout>
    @section('page-title', __('Booking') . ' | ' . $title)

    @section('meta-data')
        <meta name="description" content="{{ $description }}">
    @endsection

    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-32">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold">{{ $title }}</h2>
            <p class="text-black text-md mt-3">{{ $description }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach ($items as $item)
                <div class="bg-white rounded-lg overflow-hidden flex flex-col h-full">
                    <div class="w-full mb-2">
                        <a href="{{ route('b2b.show', $item['slug']) }}">
                            <img src="{{ $item['image']['path'] ?? asset('images/placeholder.png') }}"
                                alt="{{ $item['title'] }}" class="w-full h-80 object-cover rounded-xl">
                        </a>
                    </div>

                    <div class="flex flex-col h-full">
                        <div class="grow text-center">
                            <a href="{{ route('b2b.show', $item['slug']) }}" class="hover:text-blue-600">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ __($item['title']) }}
                                </h3>
                            </a>
                        </div>

                        <div class="pt-4 mt-auto">
                            <div class="flex items-center justify-center">
                                <button type="button"
                                    class="bg-primary text-white px-6 py-2 rounded-full hover:bg-primary/90 transition-colors cursor-pointer request-btn"
                                    data-slug="{{ $item['slug'] }}" 
                                    data-type="{{ $type }}">
                                    {{ __('Send Request') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <x-b2b.request-modal />
</x-layout.app-layout>
