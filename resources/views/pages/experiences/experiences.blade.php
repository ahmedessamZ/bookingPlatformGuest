<x-layout.app-layout>

    @section('page-title', $pageTitle )

    @section('meta-data')
        <meta name="description" content="Booking Experience Page">
    @endsection


    @if(request()->routeIs('experience'))
         <x-experience-filter />
    @elseif(request()->routeIs('stay'))
         <x-stay-filter />
    @else
    <div class="flex flex-col items-start justify-start ps-40 z-20 mt-16">
        <div class="px-5 sm:px-5 md:px-5 lg:px-24 xl:px-24 mt-16">
            <div class="flex items-start justify-start bg-white rounded-tl-xl rounded-tr-xl rounded-b-none w-80 space-x-4 transition-500">
                <h1 class="px-6 py-4 text-4xl font-bold text-gray-800 border-b-2 border-gray-300 whitespace-nowrap">
                    {{ $pageTitle }} @if (request()->routeIs('category.show')) - {{ getLocalizedKey($category, "title") }} @endif 
                </h1>
            </div>
        </div>
    </div>
    @endif

    <div class="mt-16">
        <div class="experience-details" x-data="{ filter: 'all' }">
            <!-- TRANSFORMED: Gradient background container -->
            <div class="bg-gradient-to-br from-BackgroundType to-background px-2 rounded-3xl">

                <div class="px-5 sm:px-5 md:px-5 xl:px-32 2xl:px-62">
                    <div class="py-8 rounded-3xl">
                        <!-- NEW: Single column for horizontal cards on larger screens, stack on mobile -->
                        <div class="flex flex-col gap-8">
                            @if(count($experiences) > 0)
                            @foreach ($experiences as $experience)
                                <x-experiences.experience-card :experience="$experience" />
                            @endforeach
                            @else
                                <div class="flex items-center justify-center min-h-[200px] bg-white rounded-3xl shadow-card">
                                    <div class="text-center">
                                        <i class="fas fa-search text-6xl text-customgray mb-4"></i>
                                        <p class="text-customgray text-2xl font-bold">{{ __('No experiences found') }}</p>
                                        <p class="text-subtitlecolor mt-2">{{ __('Try adjusting your search filters') }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(count($experiences) > 0)
        <x-general.pagination :pagination="$pagination" :route="$paginationRoute"/>
    @endif
</x-layout.app-layout>
