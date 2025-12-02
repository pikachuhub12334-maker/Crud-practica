@props([
 'switch' => 'false',
 'type_id',
 'pagination' => 'false',
 'search' => 'false',
 'searchName' => 'search',
 'route',
])

<div class="mb-4 flex flex-col md:flex-row justify-between items-stretch md:items-center gap-3">
    {{-- Contenedor principal --}}
    <div class="w-full md:w-3/4">
        <div
            class="flex flex-wrap md:flex-nowrap items-stretch gap-1 md:gap-0 rounded-lg shadow-sm border border-gray-300 dark:border-gray-600 overflow-hidden">
            {{-- Select de paginación --}}
            @if ($pagination != 'false')
                <div class="relative w-full sm:w-auto">
                    <select name="perPage" wire:model.live='perPage'
                        class="appearance-none w-full h-full px-3 pr-8 py-2 text-gray-600 font-medium bg-white dark:bg-gray-700 dark:text-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    {{-- Icono flecha --}}
                    <div
                        class="pointer-events-none absolute inset-y-0 right-2 flex items-center text-gray-500 dark:text-gray-300">
                        <x-lucide-chevron-down class="w-4 h-4" />
                    </div>
                </div>
            @endif
            {{-- Botones de cambio de tipo --}}
            @if ($switch != 'false')
                <div class="flex w-full sm:w-auto justify-center items-center text-center">
                    <a href="{{ route($route, ['type_id' => 1]) }}"
                        class="px-4 py-2 w-full text-sm sm:text-base transition-colors hover:bg-pink-300 dark:hover:bg-pink-600
                        {{ $type_id === '1' ? 'bg-pink-500 dark:bg-pink-800 text-white' : 'bg-white text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                        Ensamble
                    </a>

                    <a href="{{ route($route, ['type_id' => 2]) }}"
                        class="px-4 py-2 w-full text-sm sm:text-base transition-colors hover:bg-pink-300 dark:hover:bg-pink-600
                        {{ $type_id === '2' ? 'bg-pink-500 dark:bg-pink-800 text-white' : 'bg-white text-gray-800 dark:bg-gray-700 dark:text-gray-200' }}">
                        Subensamble
                    </a>
                </div>
            @endif
            {{-- Input de búsqueda --}}
            @if ($search != 'false')
                <div class="relative flex-1 w-full">
                    <input name="{{ $searchName }}" wire:model.live='{{ $searchName }}' type="search"
                        class="w-full pl-10 pr-4 py-2 text-gray-600 font-medium bg-white dark:bg-gray-700 dark:text-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-500 dark:focus:ring-blue-400"
                        placeholder="Buscar">
                    <div class="absolute top-0 left-0 inline-flex items-center p-2 text-gray-500 dark:text-gray-300">
                        <x-lucide-search class="w-5 h-5" />
                    </div>
                </div>
            @endif
        </div>
    </div>
    {{-- Botón o modal (ajustado para móviles) --}}
    <div class="mt-2 md:mt-3 flex justify-end">
        {{ $modal ?? null }}
    </div>
</div>
