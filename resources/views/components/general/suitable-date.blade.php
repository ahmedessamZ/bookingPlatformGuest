<div class="border-1 border-gray-100 p-4 rounded-lg mb-6"
    x-data="{ 
        isDateTimeOpen: false,
        init() {
            document.addEventListener('visibilitychange', () => {
                if (document.visibilityState === 'hidden') {
                    this.$nextTick(() => {
                        this.isDateTimeOpen = false;
                        $refs.timeInput.value = '';
                    });
                }
            });
        }
    }">
    <div class="flex items-center gap-2">
        <input type="checkbox" id="toggleDateTime" x-model="isDateTimeOpen"
            class="w-6 h-6 text-primary border-2 border-primary focus:ring-primary focus:ring-2 rounded-full cursor-pointer" />
        <label for="toggleDateTime" class="text-md font-medium text-gray-800 cursor-pointer">
            {{ __('Can\'t Find a Suitable Date or time?') }}
        </label>
    </div>
    <!-- Content toggled by Alpine.js -->
    <div x-show="isDateTimeOpen" x-transition class="mt-4 p-4 bg-white border rounded-lg border-gray-300">
        <p class="size-sm-md text-primary mb-4">
            {{ __('Alert: Enable this option only if you don’t find your desired dates or time available in the calendar. Please note that your request will be reviewed shortly by the host, who may accept or reject it based on their availability.') }}
        </p>
        <div>
            <label for="arrivalTime" class="block text-gray-800 font-medium mb-2">
                {{ __('Arrival Time') }}
            </label>
            <div class="relative">
                <input type="time" x-ref="timeInput" id="arrivalTime" name="arrival_time" x-bind:required="isDateTimeOpen"
                    class="w-full border rounded-lg px-3 py-2 text-gray-700 focus:ring-primary focus:border-primary cursor-pointer" />
            </div>
        </div>
    </div>
</div>