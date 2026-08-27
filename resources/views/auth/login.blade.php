<x-guest-layout>

    <h2 class="auth-card-title">Iniciar Sesión</h2>
    <p class="auth-card-sub">Bienvenido de nuevo. Ingresa tus datos para continuar.</p>

    {{-- Status de sesión --}}
    @if (session('status'))
        <div class="jet-session-status">
            {{ session('status') }}
        </div>
    @endif

    <x-validation-errors class="mb-4" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div class="jet-field">
            <x-label for="email" value="Correo electrónico" class="jet-label" />
            <x-input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="tu@correo.com"
                class="jet-input"
            />
            <x-input-error :messages="$errors->get('email')" class="jet-input-error" />
        </div>

        {{-- Contraseña --}}
        <div class="jet-field">
            <x-label for="password" value="Contraseña" class="jet-label" />
            <x-input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="••••••••"
                class="jet-input"
            />
            <x-input-error :messages="$errors->get('password')" class="jet-input-error" />
        </div>

        {{-- Recuérdame + Olvidé contraseña --}}
        <div class="jet-extras">
            <label class="jet-remember">
                <x-checkbox name="remember" id="remember_me" class="jet-checkbox" />
                <span>Recuérdame</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="jet-link">
                    ¿Olvidaste tu contraseña?
                </a>
            @endif
        </div>

        {{-- Botón --}}
        <x-button class="jet-button jet-button--full">
            Iniciar Sesión
        </x-button>

        {{-- Ir a Registro --}}
        @if (Route::has('register'))
            <div class="jet-switch">
                ¿No tienes cuenta?
                <a href="{{ route('register') }}">Regístrate gratis</a>
            </div>
        @endif
    </form>

</x-guest-layout>
