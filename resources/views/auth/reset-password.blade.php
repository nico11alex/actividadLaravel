<x-guest-layout>

    <h2 class="auth-card-title">Restablecer Contraseña</h2>
    <p class="auth-card-sub">Ingresa tu nueva contraseña</p>

    <x-validation-errors class="mb-4" />

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="jet-field">
            <x-label for="email" value="Correo Electrónico" class="jet-label" />
            <x-input id="email" class="jet-input" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
        </div>

        <div class="jet-field">
            <x-label for="password" value="Nueva Contraseña" class="jet-label" />
            <x-input id="password" class="jet-input" type="password" name="password" required autocomplete="new-password" />
        </div>

        <div class="jet-field">
            <x-label for="password_confirmation" value="Confirmar Contraseña" class="jet-label" />
            <x-input id="password_confirmation" class="jet-input" type="password" name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-end mt-6">
            <x-button class="jet-button">
                Restablecer Contraseña
            </x-button>
        </div>
    </form>

</x-guest-layout>
