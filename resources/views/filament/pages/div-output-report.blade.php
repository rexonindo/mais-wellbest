<x-filament-panels::page>
    <form wire:submit.prevent="resetTable">
        {{ $this->form }}
    </form>

    {{ $this->table }}
</x-filament-panels::page>