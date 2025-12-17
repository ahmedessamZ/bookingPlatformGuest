<div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
    <!-- Sidebar -->
    <div class="p-4">
        <ul>
            <li class="mb-6 border border-black p-3 rounded-lg">
                <button class="flex items-center gap-4 text-black text-md font-semibold">
                    <span class="rounded-full">
                        <img src="{{ asset('images/usericon.svg') }}" alt="User Icon" class="w-8 h-8">
                    </span>
                    Profile
                </button>
            </li>
            <li class="relative border border-primary rounded-lg p-2">
                <button
                    class="flex items-center justify-between w-full text-black text-md font-semibold focus:outline-hidden"
                    onclick="document.getElementById('dropdown').classList.toggle('hidden')">
                    <span class="flex items-center gap-4 rounded-lg">
                        <span class="rounded-full">
                            <img src="{{ asset('images/group.svg') }}" alt="Group Icon" class="w-10 h-10">
                        </span>
                        My Bookings
                    </span>
                    <span class="ml-auto">
                        <img src="{{ asset('images/dropdownicon.svg') }}" alt="Dropdown Icon" class="w-3 h-3">
                    </span>
                </button>
                <!-- Dropdown Menu -->
                <ul id="dropdown"
                    class="absolute left-0 w-full bg-white rounded-lg border border-gray-200 mt-4 hidden">
                    <li class="px-4 py-2 hover:text-primary cursor-pointer">Upcoming Bookings</li>
                    <li class="px-4 py-2 hover:text-primary cursor-pointer">Past Bookings</li>
                    <li class="px-4 py-2 hover:text-primary cursor-pointer">Canceled Bookings</li>
                </ul>
            </li>
        </ul>
    </div>
