@props(['disabled' => false])

<input
    {{ $disabled ? 'disabled' : '' }}
    {!! $attributes->merge([
        'class' => '
            border-gray-300
            focus:border-blue-700
            focus:ring-blue-700
            focus:ring-1
            rounded-lg
            shadow-sm
            bg-blue-50/40
            placeholder-gray-400
            text-gray-900
            w-full
            transition
            duration-200
            disabled:opacity-50
            disabled:cursor-not-allowed
        '
    ]) !!}
>
