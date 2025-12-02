@props([
    'label',
    'name',
    'variant' => 'blue',
    'value' => '',
    'options' => [], // <-- para select
    'required' => false,
    'autocomplete' => null,
    'placeholder' => '',
    'class' => '',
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
    <div class="flex show-password">
        <span class="inline-flex items-center text-sm pr-2 text-gray-500 dark:text-gray-400">
            <x-lucide-key-round class="w-7 h-7" />
        </span>
        <input
            wire:model='form.{{ $name }}'
            id="{{ $name }}"
            name="{{ $name }}"
            type="password"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            class="w-full focus:outline-none bg-transparent text-gray-950 dark:text-gray-200 {{ $class }}"
            {{ $required ? 'required' : '' }}
            {{ $autocomplete ? "autocomplete=$autocomplete" : '' }}
        />
        <span class="inline-flex items-center text-sm pr-2 text-gray-500 dark:text-gray-400 show-icon cursor-pointer">
            <x-lucide-eye class="w-7 h-7 eye-on" />
            <x-lucide-eye-off class="w-7 h-7 eye-off hidden" />
        </span>
    </div>
</div>
@error('form.' . $name)
    <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
@enderror
