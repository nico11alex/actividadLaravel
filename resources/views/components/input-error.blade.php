@props(['for', 'messages' => null])

@php
    if ($messages === null && $for) {
        $messages = $errors->get($for);
    }
@endphp

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-red-600 mt-1 space-y-0.5']) }}>
        @foreach ((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
