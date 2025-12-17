<x-layout.app-layout>

    @section('page-title', __('Booking') . ' | ' . __('Home Page'))

    @section('meta-data')
    <meta name="description" content="Booking Home Page">
    @endsection

    <x-hero />
    <x-filter />
    <x-popular-experience :experiences="$popularExperiences" />
    <x-mobile-section />
    <x-featured-experience :categories="$categories" :selected-filter-categories="$selectedFilterCategories" />
    <x-top-rated-experience :experiences="$topRatedExperiences" />
    <x-media-section :media="$media" />
    <x-categories :categories="$categories" />
    <x-testimonials :testimonials="$testimonials" />

</x-layout.app-layout>