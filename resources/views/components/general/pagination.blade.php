<nav class="flex justify-center items-center gap-x-1 mt-20" aria-label="Pagination">
    <!-- Previous Button -->
    @if($pagination['current_page'] > 1)
        <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['current_page'] - 1]) }}"
            class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-2 text-md rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100"
            aria-label="Previous">
            <i class="fa-solid fa-chevron-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} text-sm"></i>
            <span class="sr-only">Previous</span>
        </a>
    @else
        <span
            class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-2 text-md rounded-lg text-gray-400 cursor-not-allowed"
            aria-label="Previous">
            <i class="fa-solid fa-chevron-{{ app()->getLocale() === 'ar' ? 'right' : 'left' }} text-sm"></i>
            <span class="sr-only">Previous</span>
        </span>
    @endif

    <!-- Page Numbers -->
    <div class="flex items-center gap-x-1">
        @for ($page = 1; $page <= $pagination['total_pages']; $page++)
            <a @if($page != $pagination['current_page']) href="{{ request()->fullUrlWithQuery(['page' => $page]) }}" @endif class="min-h-9.5 min-w-9.5 flex justify-center items-center py-2 px-3 text-md rounded-lg focus:outline-hidden focus:bg-gray-100
                @if($page === $pagination['current_page'])
                    bg-gray-200 text-gray-800 
                @else
                    text-gray-800 hover:bg-gray-100 
                @endif">
                {{ $page }}
            </a>
        @endfor
    </div>

    <!-- Next Button -->
    @if($pagination['current_page'] < $pagination['total_pages'])
        <a href="{{ request()->fullUrlWithQuery(['page' => $pagination['current_page'] + 1]) }}"
            class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-2 text-md rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100"
            aria-label="Next">
            <span class="sr-only">Next</span>
            <i class="fa-solid fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-sm"></i>
        </a>
    @else
        <span
            class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-2 text-md rounded-lg text-gray-400 cursor-not-allowed"
            aria-label="Next">
            <span class="sr-only">Next</span>
            <i class="fa-solid fa-chevron-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }} text-sm"></i>
        </span>
    @endif
</nav>