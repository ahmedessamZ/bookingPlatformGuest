<div class="flex items-left justify-left mt-10">
    <div class="w-full">
        <div x-data="{ isOpen: false }">
            <button @click="isOpen = !isOpen"
                class="flex items-center justify-between w-full px-6 py-3 bg-white border rounded-full cursor-pointer">
                <span class="flex items-center space-x-2">
                    <img src="{{ asset('images/star.svg') }}" class="w-6 h-6" alt="star">
                    <span class="text-gray-20">
                        {{ __('See the menu') }}
                    </span>
                </span>
                <span :class="{ 'rotate-180': isOpen }" class="text-primary transform transition-transform">
                    <img src="{{ asset('images/menuicon.svg') }}" alt="star">
                </span>
            </button>

            <div x-show="isOpen" x-transition:enter="transition ease-out duration-500 transform"
                x-transition:enter-start="opacity-0 -translate-y-4 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition ease-in duration-400 transform"
                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                x-transition:leave-end="opacity-0 -translate-y-4 scale-95"
                class="p-4 mt-2 bg-white border rounded-lg shadow-xs">
                <div class="py-6 border-b text-center ">
                    {!! $menu !!}
                </div>
            </div>
        </div>
    </div>
</div>