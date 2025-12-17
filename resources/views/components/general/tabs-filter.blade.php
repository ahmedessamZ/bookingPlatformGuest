<div class="hidden md:flex gap-4">
    @foreach ($selectedFilterCategories as $category)
        <button @click="filter = '{{ $category }}'"
                :class="filter === '{{ $category }}' ? 'bg-primary text-white' : 'text-black'"
                class="px-3 py-2 sm:px-6 sm:py-2 rounded-full flex items-center justify-center cursor-pointer mb-4 sm:mb-0 text-center text-md">
            <img src="{{ getCategoryIcon($category) }}" alt="{{ $category }}" class="mr-4 ml-4 text-md"
                 :class="filter === '{{ $category }}' ? 'brightness-0 invert' : ''">
            {{ $category }}
        </button>
    @endforeach
</div>

<!-- Mobile Slider -->
<div class="block md:hidden container">
    <div class="swiper tabs-filter-swiper ">
        <div class="swiper-wrapper flex">
            @foreach ($selectedFilterCategories as $category)
                <div class="swiper-slide !w-[65%]">
                    <button @click="filter = '{{ $category }}'"
                        :class="filter === '{{ $category }}' ? 'bg-primary text-white w-full' : 'bg-gray-100 text-gray-900 w-full'"
                        class="rounded-full px-4 py-2 text-sm text-center">
                        <img src="{{ getCategoryIcon($category) }}" alt="{{ $category }}" class="mx-2 h-4 inline"
                            :class="filter === '{{ $category }}' ? 'brightness-0 invert' : ''">
                        {{ $category }}
                    </button>
                </div>
            @endforeach
        </div>
    </div>
</div>
