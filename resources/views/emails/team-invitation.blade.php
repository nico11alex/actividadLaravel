@component('mail::message')
# ¡Te han invitado a unirte al equipo **{{ $invitation->team->name }}**!

Nos alegra que formes parte de esta invitación. Para continuar, sigue las instrucciones según tu caso.

@if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::registration()))
## ¿Aún no tienes una cuenta?
Crea una cuenta haciendo clic en el siguiente botón. Una vez creada, podrás aceptar la invitación desde este mismo correo.

@component('mail::button', ['url' => route('register')])
Crear cuenta
@endcomponent

## ¿Ya tienes una cuenta?
Simplemente haz clic en el botón de abajo para unirte al equipo.

@else
Haz clic en el botón de abajo para aceptar la invitación y unirte al equipo.
@endif

@component('mail::button', ['url' => $acceptUrl])
Aceptar invitación
@endcomponent

Si no esperabas esta invitación, puedes ignorar este mensaje sin problema.
@endcomponent
