<x-guest-layout>

    <h2 class="auth-card-title">Verificar Correo</h2>
    <p class="auth-card-sub">Confirma tu dirección de correo</p>

    <div class="mb-4 text-sm text-gray-600">
        Antes de continuar, verifica tu dirección de correo haciendo clic en el enlace que te enviamos. Si no recibiste el correo, te enviaremos otro con gusto.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="jet-session-status">
            Se ha enviado un nuevo enlace de verificación a tu dirección de correo.
        </div>
    @endif

    <div class="mt-6 flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}" class="flex-1">
            @csrf
            <x-button type="submit" class="jet-button jet-button--full">
                Reenviar Correo de Verificación
            </x-button>
        </form>

        <div class="flex gap-2">
            <a href="{{ route('profile.show') }}" class="jet-link">
                Editar Perfil
            </a>

            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="jet-link">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

</x-guest-layout>
