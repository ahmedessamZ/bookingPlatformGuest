<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . $article['title'])

    @section('meta-data')
        <meta name="description" content="{{ $article['title'] }}">
        <link rel="canonical" href="{{ route('blog.show', $article['slug']) }}">
    @endsection

    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-32">

        <div class="flex justify-start my-5">
            <a href="{{ route('blog.index') }}"
                class="border-2 text-customgray border-borderbutton px-8 py-3 rounded-full flex items-center hover:text-semibold hover:border-gray-400 transition duration-300">
                <img src="{{ asset('images/arrow_right.svg') }}" class="me-2 rotate-180 rtl:rotate-0" alt="arrow">
                {{ __('Back to Blog') }}
            </a>
        </div>
        <div class="relative w-full h-[600px] bg-primary/50 rounded-3xl overflow-hidden bg-cover bg-center"
            style="background-image: url('{{ $article['wide_image']['path'] ?? asset('images/placeholder.png') }}');">
        </div>

        <div class="flex flex-col gap-3 justify-center items-center text-center mt-8 mb-2">
            <h1 class="text-lg lg:text-2xl font-bold">
                {{ $article['title'] }}
            </h1>

            <div class="flex items-center">
                <img src="{{ $article['author']['avatar']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                    alt="{{ $article['author']['name'] }}" class="w-8 h-8 rounded-full bg-primary/50">
                <div class="mx-3">
                    <p class="text-gray-500 text-md">
                        {{ $article['author']['name'] }}
                    </p>
                </div>
            </div>

            <span class="text-gray-500 text-md">
                {{ $article['date'] }}
            </span>
        </div>

        <hr>

        <div class="mt-8 mb-2 rich-content">
            {!! $article['content'] !!}
            </article>
        </div>

    </div>

</x-layout.app-layout>