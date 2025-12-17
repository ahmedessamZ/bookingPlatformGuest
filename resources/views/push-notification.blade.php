<x-filament::page>
    <form wire:submit.prevent="sendNotification">
        {{ $this->form }}
        <br>
        <x-filament::button type="submit">
            Send Notification
        </x-filament::button>
    </form>
</x-filament::page>
