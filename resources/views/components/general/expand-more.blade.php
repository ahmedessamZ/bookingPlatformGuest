<a href="#" @click.prevent="expanded = !expanded"
    class="text-primary font-semibold flex items-center pb-3">
    <span x-show="!expanded" class="flex items-center">
        {{ __('See More') }}
        <img src="{{ asset('images/angeldown.svg') }}" alt="See more"
            class="w-7 px-2">
    </span>
    <span x-show="expanded" class="flex items-center">
        {{ __('See Less') }}
        <img src="{{ asset('images/angeltop.svg') }}" alt="See less"
            class="w-7 px-2">
    </span>
</a>