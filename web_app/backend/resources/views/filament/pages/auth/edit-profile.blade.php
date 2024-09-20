<x-filament-panels::page>

    @foreach ($this->getForms() as $form)
        <x-filament-panels::form wire:submit="submit{{ ucfirst($form) }}">
            {{ $this->{$form} }}
        </x-filament-panels::form>
    @endforeach

</x-filament-panels::page>
