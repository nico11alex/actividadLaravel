<x-guest-layout>

    <h2 class="auth-card-title">Recuperar Contraseña</h2>
    <p class="auth-card-sub">Ingresa tu correo y te enviaremos un enlace para restablecer tu contraseña.</p>

    @if (session('status'))
        <div class="jet-session-status">
            {{ session('status') }}
        </div>
    @endif

    <x-validation-errors class="mb-4" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="jet-field">
            <x-label for="email" value="Correo electrónico" class="jet-label" />
            <x-input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                placeholder="tu@correo.com"
                class="jet-input"
            />
            <x-input-error :messages="$errors->get('email')" class="jet-input-error" />
        </div>

        <x-button class="jet-button jet-button--full">
            Enviar enlace de recuperación
        </x-button>

        <div class="jet-switch">
            <a href="{{ route('login') }}">← Volver al inicio de sesión</a>
        </div>
    </form>

</x-guest-layout>
