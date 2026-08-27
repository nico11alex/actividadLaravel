<!DOCTYPE html>
<html>
<body style="background:#F4F6FB; font-family:Arial, sans-serif; padding:40px;">

<div style="background:white; max-width:600px; margin:auto; padding:30px; border-radius:15px;">

<h1 style="color:#001F6D; text-align:center;">
🚴 VeloStudio
</h1>

<h2 style="color:#001F6D;">
Bienvenido {{ $user->name }}
</h2>

<p style="color:#555; font-size:16px;">
Gracias por registrarte en VeloStudio. Estamos felices de tenerte con nosotros.
</p>

<p style="color:#555; font-size:16px;">
Desde tu cuenta podrás explorar productos, gestionar tus pedidos y disfrutar de una mejor experiencia en nuestra tienda.
</p>

<a href="{{ route('dashboard') }}"
style="display:inline-block; background:#0039A6; color:white; padding:12px 25px; border-radius:8px; text-decoration:none;">
Entrar a mi cuenta
</a>

<p style="margin-top:30px; color:#555;">
Equipo VeloStudio
</p>

</div>

</body>
</html>
