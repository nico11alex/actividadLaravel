<x-guest-layout>

    <h2 class="auth-card-title">Confirmar Contraseña</h2>
    <p class="auth-card-sub">Esta es un área segura de la aplicación. Por favor confirma tu contraseña antes de continuar.</p>

    <x-validation-errors class="mb-4" />

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="jet-field">
            <x-label for="password" value="Contraseña" class="jet-label" />
            <x-input id="password" class="jet-input" type="password" name="password" required autocomplete="current-password" autofocus />
        </div>

        <div class="flex justify-end mt-6">
            <x-button class="jet-button">
                Confirmar
            </x-button>
        </div>
    </form>

</x-guest-layout>
