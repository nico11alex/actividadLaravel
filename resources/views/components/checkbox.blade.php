<input
    type="checkbox"
    {!! $attributes->merge([
        'class' => '
            rounded
            border-gray-300
            text-blue-700
            shadow-sm
            focus:ring-blue-700
            focus:ring-offset-0
            cursor-pointer
            transition
            duration-150
        '
    ]) !!}
>
