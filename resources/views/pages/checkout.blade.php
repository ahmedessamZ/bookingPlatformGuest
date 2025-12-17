<x-layout.app-layout>

    @section('page-title', __('Confirm Pay Page'))

    @section('meta-data')
        <meta name="description" content="Booking Experience Page">
    @endsection

    <x-checkout :experience="$experience" :experienceDates="$experienceDates"/>

</x-layout.app-layout>
