<x-filament::page>
    <!-- The form submits to the saveTranslations() method -->
    <form wire:submit.prevent="saveTranslations">
        {{ $this->form }}
        <x-filament::button type="submit" class="mt-4">
            Save Translations
        </x-filament::button>
    </form>
</x-filament::page>