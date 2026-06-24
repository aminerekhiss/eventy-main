@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 space-y-1 mt-2']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-2"><svg class="w-4 h-4 text-red-600 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.454 9.69A1.75 1.75 0 0 1 16.454 16H3.546a1.75 1.75 0 0 1-1.743-2.21l5.454-9.69zM11 13a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm-1-5a.75.75 0 0 0-.75.75v2.5c0 .414.336.75.75.75s.75-.336.75-.75v-2.5A.75.75 0 0 0 10 8z" clip-rule="evenodd"/></svg><span>{{ $message }}</span></li>
        @endforeach
    </ul>
@endif
