@props([
'columns' => [],
'rows' => [],
'variant' => 'blue',
'actions' => 'false',
'pagination' => 'false'
])

@php
$base = 'text-center text-white dark:text-gray-200 font-bold border-b sticky';
$variants = [
    'tokyo-pink'     => 'bg-[#FF2D95] text-white',
    'tokyo-magenta'  => 'bg-[#FF00C8] text-white',
    'tokyo-blue'     => 'bg-[#00D1FF] text-white',
    'tokyo-purple'   => 'bg-[#9A00FF] text-white',
    'tokyo-red'      => 'bg-[#FF0033] text-white',
    'tokyo-yellow'   => 'bg-[#FFE600] text-black',
    'tokyo-mint'     => 'bg-[#48FFB2] text-black',
    'tokyo-dark'     => 'bg-[#0A0A1A] text-pink-400',
    'tokyo-gradient-1' => 'bg-gradient-to-r from-[#FF00C8] to-[#00D1FF] text-white',
    'tokyo-gradient-2' => 'bg-gradient-to-r from-[#9A00FF] to-[#FF2D95] text-white',
];
$selected = $variants[$variant] ?? $variants['tokyo-pink'];
$classes = "$base $selected";
@endphp

<div>
    <div class="overflow-x-auto rounded-lg shadow overflow-y-auto relative">
        <table
            class="border-collapse table-auto w-full whitespace-no-wrap bg-white dark:bg-gray-800 table-striped relative text-sm 2xl:text-base">
            <thead>
                <tr class="{{ $classes }}">
                    @foreach ($columns as $column)
                    <th class="px-6 py-2 tracking-wider uppercase">
                        {{ $column }}
                    </th>
                    @endforeach
                    {{-- Columna extra para acciones --}}
                    @if ($actions != 'false')
                    <th class="px-6 py-2 tracking-wider uppercase">Acciones</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($rows as $row)
                <tr
                    class="hover:bg-gray-200 border-b border-gray-300 text-center text-gray-700 dark:text-gray-200 dark:hover:bg-gray-700 text-sm 2xl:text-base">
                    {{-- Columnas dinamicas --}}
                    @foreach (array_keys($columns) as $key)
                    <td>
                        {{ $row[$key] }}
                    </td>
                    @endforeach

                    {{-- Acciones --}}
                    @if ($actions != 'false')
                    <td>
                        <x-ui.button type="button" wire:click="$dispatch('updateRow', { rowId: {{ $row->id }} })"
                            variant="neonBlue" icon="lucide-pen" />

                        <x-ui.button type="button"
                            wire:click="$dispatch('confirmDelete', { modelId: {{ $row->id }}, eventToEmit: 'deleteRow' })"
                            variant="neonBlue" icon="lucide-trash-2" />
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ count($columns) + (isset($actions) ? 1 : 0) }}"
                        class="text-center text-2xl px-5 py-5 border-b border-gray-200 text-gray-700 dark:text-gray-200">
                        <span>Sin registros</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>