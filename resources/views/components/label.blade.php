@props(['value'])

<label
    {{ $attributes->merge([
        'class' => '
            block
            text-xs
            font-semibold
            text-blue-900
            uppercase
            tracking-wider
            mb-1
        '
    ]) }}
>
    {{ $value ?? $slot }}
</label>
