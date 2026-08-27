<x-guest-layout>

    <h2 class="auth-card-title">Verificación en Dos Pasos</h2>
    <p class="auth-card-sub">Confirma tu identidad</p>

    <div x-data="{ recovery: false }">
        <div class="mb-4 text-sm text-gray-600" x-show="! recovery">
            Ingresa el código de autenticación proporcionado por tu aplicación autenticadora.
        </div>

        <div class="mb-4 text-sm text-gray-600" x-cloak x-show="recovery">
            Ingresa uno de tus códigos de recuperación de emergencia.
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('two-factor.login') }}">
            @csrf

            <div class="jet-field" x-show="! recovery">
                <x-label for="code" value="Código" class="jet-label" />
                <x-input id="code" class="jet-input" type="text" inputmode="numeric" name="code" autofocus x-ref="code" autocomplete="one-time-code" placeholder="000000" />
            </div>

            <div class="jet-field" x-cloak x-show="recovery">
                <x-label for="recovery_code" value="Código de Recuperación" class="jet-label" />
                <x-input id="recovery_code" class="jet-input" type="text" name="recovery_code" x-ref="recovery_code" autocomplete="one-time-code" placeholder="XXXX-XXXX-XXXX" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <button type="button" class="jet-link text-sm"
                                x-show="! recovery"
                                x-on:click="
                                    recovery = true;
                                    $nextTick(() => { $refs.recovery_code.focus() })
                                ">
                    Usar código de recuperación
                </button>

                <button type="button" class="jet-link text-sm"
                                x-cloak
                                x-show="recovery"
                                x-on:click="
                                    recovery = false;
                                    $nextTick(() => { $refs.code.focus() })
                                ">
                    Usar código de autenticación
                </button>

                <x-button class="jet-button">
                    Iniciar Sesión
                </x-button>
            </div>
        </form>
    </div>

</x-guest-layout>
