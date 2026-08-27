@props(['type' => 'submit'])

<button
    type="{{ $type }}"
    {{ $attributes->merge([
        'class' => '
            inline-flex
            items-center
            justify-center
            w-full
            px-6
            py-3
            bg-blue-800
            hover:bg-blue-700
            active:bg-blue-900
            text-white
            font-bold
            text-sm
            uppercase
            tracking-widest
            rounded-lg
            border border-transparent
            shadow-sm
            hover:shadow-md
            hover:-translate-y-px
            transition
            duration-200
            focus:outline-none
            focus:ring-2
            focus:ring-blue-700
            focus:ring-offset-2
            disabled:opacity-50
            disabled:cursor-not-allowed
        '
    ]) }}
>
    {{ $slot }}
</button>
