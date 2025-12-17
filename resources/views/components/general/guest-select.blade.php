<div x-data="{
    open: false,
    males: 0,
    females: 0,
    children: 0,
    get guestSummary() {
        let parts = [];
        if (document.dir === 'ltr') {
            if (this.males > 0) parts.push(this.males + ' Male');
            if (this.females > 0) parts.push(this.females + ' Female');
            if (this.children > 0) parts.push(this.children + ' Child');
            return parts.length ? parts.join(' - ') : 'Select Guests';
        } else {
            if (this.males > 0) parts.push(this.males + ' ذكر');
            if (this.females > 0) parts.push(this.females + ' أنثى');
            if (this.children > 0) parts.push(this.children + ' طفل');
            return parts.length ? parts.join(' - ') : 'اختر الضيوف';
        }
    }
}" class="mb-6">
    <button @click="open = !open"
        class="w-full px-4 py-3 border border-gray-300 rounded-lg flex justify-between items-center cursor-pointer">
        <span class="text-black" x-text="guestSummary"></span>
        <img :class="{ 'rotate-180': open }" class="transition-transform duration-300"
            src="{{ asset('images/menuicon.svg') }}" alt="dropdown">
    </button>

    <div x-show="open" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 transform scale-95" x-transition:enter-end="opacity-100 transform scale-100"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 transform scale-100"
        x-transition:leave-end="opacity-0 transform scale-95"
        class="mt-2 p-4 bg-white border border-gray-200 rounded-lg ">

        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-gray-800">Males</span>
                <div class="flex items-center space-x-3">
                    <button @click="males > 0 ? males-- : null"
                        class="w-8 h-8 rounded-full border-1 border-primary text-primary flex items-center justify-center cursor-pointer">-</button>
                    <span class="w-8 text-center" x-text="males"></span>
                    <button @click="males++"
                        class="w-8 h-8 rounded-full border-1 border-primary text-primary flex items-center justify-center cursor-pointer">+</button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-gray-800">Females</span>
                <div class="flex items-center space-x-3">
                    <button @click="females > 0 ? females-- : null"
                        class="w-8 h-8 rounded-full border-1 border-primary text-primary flex items-center justify-center cursor-pointer">-</button>
                    <span class="w-8 text-center" x-text="females"></span>
                    <button @click="females++"
                        class="w-8 h-8 rounded-full border-1 border-primary text-primary flex items-center justify-center cursor-pointer">+</button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <span class="text-gray-800">Children</span>
                <div class="flex items-center space-x-3">
                    <button @click="children > 0 ? children-- : null"
                        class="w-8 h-8 rounded-full border-1 border-primary text-primary flex items-center justify-center cursor-pointer">-</button>
                    <span class="w-8 text-center" x-text="children"></span>
                    <button @click="children++"
                        class="w-8 h-8 rounded-full border-1 border-primary text-primary flex items-center justify-center cursor-pointer">+</button>
                </div>
            </div>
        </div>
    </div>
</div>
