<x-layout.app-layout>
    <div class="container py-16">
        <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm p-8 mt-32">
            <div class="space-y-8 text-center">
                <div class="animate-bounce-slow">
                    <img class="img-fluid mx-auto w-48" src="{{ asset('images/Group 313.svg') }}" alt="Success">
                </div>
                <div class="space-y-3">
                    <h2 class="text-3xl font-bold text-green-600">{{ __("pay-success") }}</h2>
                    <p class="text-gray-600">{{ __("Your payment has been processed successfully") }}</p>
                </div>
                <div>
                    <a href="{{\LaravelLocalization::localizeURL('/')}}" 
                       class="inline-block px-8 py-4 bg-primary text-white rounded-lg transition duration-300 ease-in-out transform hover:scale-105 hover:bg-primary-dark hover:shadow-lg">
                        {{ __("Back To Home Page") }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout.app-layout>
