<div class="p-4">
    <div class="flex items-center gap-2">
        <div class="flex-1">
            <input 
                type="text" 
                value="{{ $paymentLink }}" 
                readonly
                class="block w-full border-gray-300 rounded-lg shadow-sm bg-gray-50 dark:bg-gray-700 dark:border-gray-600 text-gray-900 dark:text-gray-100 focus:border-primary-500 focus:ring-primary-500 disabled:opacity-70 cursor-text"
            >
        </div>
        <button
            type="button"
            x-on:click="
                window.navigator.clipboard.writeText('{{ $paymentLink }}');
                $dispatch('notify', {
                    message: 'Payment link copied to clipboard',
                    status: 'success'
                })
            "
            class="shrink-0 fi-btn fi-btn-size-sm inline-flex items-center justify-center gap-1 font-medium rounded-lg px-3 py-2 text-sm text-white bg-primary-600 hover:bg-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-600 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition duration-75"
        >
            <x-heroicon-s-clipboard-document class="h-5 w-5"/>
        </button>
    </div>
</div>
