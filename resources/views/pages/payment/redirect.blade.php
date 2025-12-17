<x-layout.app-layout>
    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <div class="mb-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
            <h2 class="text-xl mb-4">{{ __('Redirecting to payment gateway...') }}</h2>
            <form id="payment_form" action="{{ $gatewayUrl }}" method="POST">
                @foreach($postData as $key => $value)
                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                @endforeach
            </form>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('payment_form').submit();
                });
            </script>
        </div>
    </div>
</x-layout.app-layout>
