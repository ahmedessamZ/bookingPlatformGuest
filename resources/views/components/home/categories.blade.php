<div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62 py-8">

    <x-general.section-heading :title="$exploreTitle" :description="$exploreDescription" />

    <div class="swiper exploreSwiper">
        <div class="swiper-wrapper">
            @foreach ($categories as $category)
            <div class="swiper-slide">
                <a href="{{ route('category.show', $category['id']) }}">
                    <div class="explore-experience mx-2">
                        <img src="{{ $category['image']['path_thumbnail'] ?? asset('images/placeholder.png') }}"
                        alt="{{ $category['name'] }}"
                        class="w-full h-40 rounded-t-2xl exploreimg transition-all duration-500 transform origin-center group-hover:scale-110 group-hover:opacity-90 group-hover:translate-y-1 group-hover:shadow-lg object-cover" />
                    <div class="explore border-1 border-gray-200 rounded-b-2xl p-2 lg:p-4 flex flex-col items-center justify-center">
                        <h3 class="text-md lg:text-tabs font-semibold text-center line-clamp-1">
                            {{ $category['name'] }}
                        </h3>
                        <p class="text-gray-500 text-center line-clamp-1">{{$category['experiences_count']}}</p>
                    </div>
                </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>

</div>

<div class="flex justify-center mt-4 space-x-4" style="margin-bottom: 60px;">
    <button id="categoryprevArrow" class="bg-white px-4 py-2 border-2 border-gray-200 rounded-full cursor-pointer">
        <i class="fas fa-chevron-left text-gray rtl:rotate-180"></i>
    </button>
    <button id="categorynextArrow" class="bg-white px-4 py-2 border-2 border-gray-200 rounded-full cursor-pointer">
        <i class="fas fa-chevron-right text-gray rtl:rotate-180"></i>
    </button>
</div>