@props([
    'variant' => 'blue',
    'showModal' => 'hidden',
    'actionModal' => '',
    'button' => 'true',
    'width' => 'fill'
])

@php
    $base = 'flex justify-between items-center rounded-t-lg text-xl p-2';
    $variants =  [
        'blue' => 'bg-sky-600 dark:bg-sky-900',
        'pink' => 'bg-pink-600 dark:bg-pink-900',
    ];
    $selected = $variants[$variant] ?? $variants['blue'];
    $classes = "$base $selected";
@endphp

<div class="flex">
    @if ($button != 'false')
        <x-ui.button wire:click="$set('showModal', 'flex')" variant="{{ $variant }}" icon="lucide-plus">Agregar</x-ui.button>
    @endif
    <div class="{{ $showModal }} fixed items-center justify-center overflow-auto z-50 bg-black/40 left-0 right-0 top-0 bottom-0">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-2xl mx-4 w-{{ $width }}">
            <!-- Modal Header -->
            <div {{ $attributes->merge(['class' => $classes]) }}>
                <p class="text-white">{{ $actionModal != 'update' ? "AGREGAR" : "MODIFICAR" }}</p>
                <button wire:click="closeModal" class="transition-all ease-in-out duration-300 rounded-md ring-sky-200 focus:ring-2">
                    <x-lucide-x class="text-white cursor-pointer w-8 h-8" />
                </button>
            </div>
            <!-- Modal body -->
            <form wire:submit.prevent={{ $actionModal }}>
                <div class="px-3 py-4">
                    {{ $body }}
                </div>
                <!-- Modal footer -->
                <div class="p-4">
                    <x-ui.button variant="{{ $variant }}" icon="lucide-user-plus">GUARDAR</x-ui.button>
                    <x-ui.button type="button" wire:click="closeModal" variant="{{ $variant }}" icon="lucide-x">CANCELAR</x-ui.button>
                </div>
            </form>
        </div>
    </div>
</div>
