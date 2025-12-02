@props([
'type' => 'submit',
'variant' => 'blue',
'icon' => null,
'iconRight' => null,
'as' => 'button',
'id' => null,
])

@php
$base = 'px-4 py-2 rounded-lg text-white font-semibold transition-all duration-200 shadow-[0_0_10px_var(--tw-shadow-color)]';

$variants = [
    // --- Tus variantes originales ---
    'pink' => 'bg-pink-500 hover:bg-pink-300 focus:ring-pink-400 dark:bg-pink-900 dark:hover:bg-pink-600 shadow-pink-500',
    'blue'      => 'bg-sky-500 hover:bg-sky-300 focus:ring-sky-400 dark:bg-sky-900 dark:hover:bg-sky-600 shadow-sky-500',
    'green'     => 'bg-green-500 hover:bg-green-300 dark:bg-green-900 dark:hover:bg-green-600 shadow-green-500',

    // --- Variantes Japan Neon ---
    'neonPink'   => 'bg-[#FF00C8] hover:bg-[#FF30D8] shadow-[#FF00C8] dark:bg-[#B8009A]',
    'neonBlue'   => 'bg-[#00E5FF] hover:bg-[#4DF2FF] shadow-[#00E5FF] text-black dark:bg-[#009EB2]',
    'neonPurple' => 'bg-[#9D00FF] hover:bg-[#B64DFF] shadow-[#9D00FF] dark:bg-[#6F00B2]',
    'neonGreen'  => 'bg-[#39FF14] hover:bg-[#6BFF51] shadow-[#39FF14] text-black dark:bg-[#1FA309]',
];

$selected = $variants[$variant] ?? $variants['blue'];
$classes = "$base $selected";
@endphp

@if ($as === 'a')
<a {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
    @endif
    {{ $slot }}
    @if($iconRight)
        <x-dynamic-component :component="$iconRight" class="w-5 h-5" />
    @endif
</a>
@else
<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} id="{{ $id }}">
    @if($icon)
        <x-dynamic-component :component="$icon" class="w-5 h-5" />
    @endif
    {{ $slot }}
    @if($iconRight)
        <x-dynamic-component :component="$iconRight" class="w-5 h-5" />
    @endif
</button>
@endif
