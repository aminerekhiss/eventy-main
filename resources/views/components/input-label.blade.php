@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-gray-700']) }}>
    <span class="text-sm font-medium text-gray-700">{{ $value ?? $slot }}</span>
</label>
