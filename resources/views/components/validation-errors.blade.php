@props(['status'])

@if ($errors->any())
    <div class="jet-validation-errors">
        <p class="jet-validation-errors__title">
            Corrige los siguientes errores:
        </p>
        <ul class="jet-validation-errors__list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
