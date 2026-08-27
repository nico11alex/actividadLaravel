<x-guest-layout>

    <h2 class="auth-card-title">Crear Cuenta</h2>
    <p class="auth-card-sub">Únete a VeloStudio y disfruta de beneficios exclusivos para ciclistas.</p>

    <x-validation-errors class="mb-4" />

    <form method="POST" action="{{ route('register') }}">
        @csrf

        {{-- Nombre --}}
        <div class="jet-field">
            <x-label for="name" value="Nombre completo" class="jet-label" />
            <x-input
                id="name"
                type="text"
                name="name"
                :value="old('name')"
                required
                autofocus
                autocomplete="name"
                placeholder="Juan Pérez"
                class="jet-input"
            />
            <x-input-error :messages="$errors->get('name')" class="jet-input-error" />
        </div>

        {{-- Email --}}
        <div class="jet-field">
            <x-label for="email" value="Correo electrónico" class="jet-label" />
            <x-input
                id="email"
                type="email"
                name="email"
                :value="old('email')"
                required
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
                autocomplete="new-password"
                placeholder="Mínimo 8 caracteres"
                class="jet-input"
            />
            <x-input-error :messages="$errors->get('password')" class="jet-input-error" />
        </div>

        {{-- Confirmar Contraseña --}}
        <div class="jet-field">
            <x-label for="password_confirmation" value="Confirmar contraseña" class="jet-label" />
            <x-input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repite tu contraseña"
                class="jet-input"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="jet-input-error" />
        </div>

        {{-- Términos --}}
        @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
            <div class="jet-field" style="margin-bottom: 1.5rem;">
                <label class="jet-terms">
                    <x-checkbox name="terms" id="terms" class="jet-checkbox" required />
                    <span>
                        Acepto los
                        <a href="{{ route('terms.show') }}" class="jet-link" target="_blank">
                            Términos de Servicio
                        </a>
                        y la
                        <a href="{{ route('policy.show') }}" class="jet-link" target="_blank">
                            Política de Privacidad
                        </a>
                    </span>
                </label>
                <x-input-error :messages="$errors->get('terms')" class="jet-input-error" />
            </div>
        @endif

        {{-- Botón --}}
        <x-button class="jet-button jet-button--full">
            Crear mi cuenta
        </x-button>

        {{-- Ir a Login --}}
        <div class="jet-switch">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Inicia sesión aquí</a>
        </div>
    </form>

</x-guest-layout>
