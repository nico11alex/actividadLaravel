<button
    {{ $attributes->merge([
        'type' => 'button',
        'class' => '
            inline-flex
            items-center
            justify-center
            px-5
            py-2.5
            bg-white
            hover:bg-blue-50
            text-blue-800
            hover:text-blue-900
            font-semibold
            text-sm
            uppercase
            tracking-wider
            rounded-lg
            border-2
            border-blue-800
            hover:border-blue-700
            shadow-sm
            transition
            duration-200
            focus:outline-none
            focus:ring-2
            focus:ring-blue-700
            focus:ring-offset-2
        '
    ]) }}
>
    {{ $slot }}
</button>
