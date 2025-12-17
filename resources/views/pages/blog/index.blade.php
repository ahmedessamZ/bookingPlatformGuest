<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . __('blog Page'))

    @section('meta-data')
        <meta name="description" content="Booking Blog Page">
    @endsection

    <!-- Banner Article -->
    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-32">
        @if($coverArticle)
            <div class="relative w-full h-[500px] bg-primary/50 rounded-3xl overflow-hidden bg-cover bg-center"
                style="background-image: url('{{ $coverArticle['wide_image']['path'] ?? asset('images/placeholder.png') }}');">
                <div class="relative w-full h-full p-12">
                    <div class="text-white w-full lg:max-w-2xl mt-6 rtl:text-right">
                        <a href="{{ route('blog.show', $coverArticle['slug']) }}">
                            <h1 class="text-lg lg:text-3xl font-bold mb-2">
                                {{ $coverArticle['title'] }}
                            </h1>
                        </a>

                        <div class="absolute bottom-10 flex items-center text-white w-full">
                            {{-- Date --}}
                            <div class="text-md text-white">
                                {{ $coverArticle['date'] }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <!-- Banner Article -->

    <!-- Popular Articles -->
    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-4">
        <div class="py-10 bg-white">
            <div class="container mx-auto px-4">
                <div class="text-center mb-14 mt-4">
                    <h2 class="text-3xl font-bold"> {{ __('Popular Post') }} </h2>
                    <p class="text-black mt-2">
                        {{ __('Ideas, trends, and inspiration for a brighter future') }}
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">

                    @if($popularArticles['first'])
                        <div class="col-span-1 lg:col-span-5">
                            <div class="relative overflow-hidden">
                                <a href="{{ route('blog.show', $popularArticles['first']['slug']) }}">
                                    <img src="{{ $popularArticles['first']['image']['path'] ?? asset('images/placeholder.png') }}"
                                        alt="{{ $popularArticles['first']['title'] }}"
                                        class="w-full lg:h-[450px] object-cover rounded-xl" />
                                </a>
                            </div>
                            <div class="mt-4 bg-white">
                                <a href="{{ route('blog.show', $popularArticles['first']['slug']) }}">
                                    <h3 class="text-lg lg:text-3xl font-medium line-clamp-2">
                                        {{ $popularArticles['first']['title'] }}
                                    </h3>
                                </a>
                                <div class=" flex items-center justify-between mt-4">
                                    <div class="flex items-center space-x-3">
                                        <span class="w-12 h-12">
                                            <img src="{{ $popularArticles['first']['author']['avatar']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                                                alt="{{ $popularArticles['first']['author']['name'] }}"
                                                class="w-full h-full rounded-full object-cover" />
                                        </span>
                                        <span class="text-gray-500 text-md">
                                            {{ $popularArticles['first']['author']['name'] }}
                                        </span>
                                    </div>
                                    <span class="text-gray-500 text-md">
                                        {{ $popularArticles['first']['date'] }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="col-span-1 lg:col-span-7 space-y-8">

                        @foreach ($popularArticles['other'] as $popularArticle)

                            <div class="flex flex-wrap md:flex-nowrap items-start space-x-0 md:space-x-8">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-2 lg:gap-8">
                                    <a href="{{ route('blog.show', $popularArticle['slug']) }}">
                                        <img src="{{ $popularArticle['image']['path'] ?? asset('images/placeholder.png') }}"
                                            alt="{{ $popularArticle['title'] }}"
                                            class="w-full h-72 object-cover rounded-2xl" />
                                    </a>
                                    <div class="mt-4 bg-white">
                                        <a href="{{ route('blog.show', $popularArticle['slug']) }}">
                                            <h3 class="text-lg lg:text-3xl font-medium line-clamp-3">
                                                {{ $popularArticle['title'] }}
                                            </h3>
                                        </a>
                                        <div class="flex items-center justify-between mt-4">
                                            <div class="flex items-center space-x-3">
                                                <span class="w-12 h-12">
                                                    <img src="{{ $popularArticle['author']['avatar']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                                                        alt="{{ $popularArticle['author']['name'] }}"
                                                        class="w-full h-full rounded-full object-cover" />
                                                </span>
                                                <span class="text-gray-500 text-md">
                                                    {{ $popularArticle['author']['name'] }}
                                                </span>
                                            </div>
                                            <span class="text-gray-500 text-md">
                                                {{ $popularArticle['date'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Popular Articles -->


    <!-- All Articles -->
    <div class="px-5 md:px-5 xl:px-32 2xl:px-62 mt-16">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold"> {{ __('Trending Post') }} </h2>
            <p class="text-black text-md mt-3">
                {{ __('Discover how innovation and creativity drive meaningful change') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach ($articles as $article)
                <div class="bg-white rounded-lg overflow-hidden flex flex-col h-full">
                    <div class="w-full mb-2">
                        <a href="{{ route('blog.show', $article['slug']) }}">
                            <img src="{{ $article['image']['path'] ?? asset('images/placeholder.png') }}"
                                alt="{{ $article['title'] }}" class="w-full h-80 object-cover rounded-xl">
                        </a>
                    </div>

                    <div class="flex flex-col h-full">
                        <div class="grow">
                            <a href="{{ route('blog.show', $article['slug']) }}" class="hover:text-blue-600">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ $article['title'] }}
                                </h3>
                            </a>
                        </div>

                        <div class="pt-4 mt-auto">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <img src="{{ $article['author']['avatar']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                                        alt="{{ $article['author']['name'] }}" class="w-8 h-8 rounded-full">
                                    <div class="mx-3">
                                        <p class="text-gray-500 text-md">
                                            {{ $article['author']['name'] }}
                                        </p>
                                    </div>
                                </div>
                                <p class="text-gray-500 text-md">
                                    {{ $article['date'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            @endforeach

        </div>
    </div>
    <!-- All Articles -->

    <x-general.pagination :pagination="$pagination" :route="'blog.index'" />

</x-layout.app-layout>