@props([
  'label',
  'name',
  'type' => 'text', // puede ser 'text', 'email', 'select', etc.
  'variant' => 'blue',
  'icon' => null,
  'value' => '',
  'options' => [], // <-- para select
  'required' => false,
  'autocomplete' => null,
  'placeholder' => '',
  'class' => '',
  'wireModel' => null, // para select
])

@php
    $variants = [
        'pink' => 'mb-4 border-b-2 border-pink-500 dark:border-pink-900 ',
        'blue' => 'mb-4 border-b-2 border-sky-500 dark:border-blue-900',
    ];
    $selected = $variants[$variant] ?? $variants['blue'];
@endphp

<div {{ $attributes->merge(['class' => $selected]) }}>
  <label for="{{ $name }}" class="block mb-1 text-xl font-medium text-gray-700 dark:text-gray-200">
    {{ $label }}
  </label>

<div class="flex">
  @if ($icon)
    <span class="inline-flex items-center text-sm pr-2 text-gray-500 dark:text-gray-400">
      <x-dynamic-component :component="$icon" class="w-7 h-7" />
    </span>
  @endif

  <input
    wire:model.defer="{{ $wireModel ?? 'form.' . $name }}"
    id="{{ $name }}"
    name="{{ $name }}"
    type="{{ $type }}"
    step="0.001"
    value="{{ old($name, $value) }}"
    placeholder="{{ $placeholder }}"
    class="w-full focus:outline-none bg-transparent text-gray-950 dark:text-gray-200 {{ $class }}"
    {{ $required ? 'required' : '' }}
    {{ $autocomplete ? "autocomplete=$autocomplete" : '' }}
  >

</div>

</div>
@error('form.' . $name)
 <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
@enderror
