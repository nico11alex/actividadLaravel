<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifica tu correo</title>
</head>
<body style="margin:0;padding:0;background:#F4F6FB;font-family:'Segoe UI',Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#F4F6FB;padding:40px 20px;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px;width:100%;">

                <!-- Header -->
                <tr>
                    <td align="center" style="padding:35px 0 25px;">
                        <div style="font-size:36px;font-weight:900;letter-spacing:2px;color:#001F6D;text-transform:uppercase;">
                            Velo<span style="color:#4DA3FF;">Studio</span>
                        </div>
                    </td>
                </tr>

                <!-- Main Card -->
                <tr>
                    <td style="background:#FFFFFF;border-radius:16px;padding:45px 40px;box-shadow:0 8px 30px rgba(0,31,109,0.08);">

                        <!-- Lock Icon -->
                        <table cellpadding="0" cellspacing="0" style="width:100%;">
                            <tr>
                                <td align="center" style="padding-bottom:20px;">
                                    <div style="width:64px;height:64px;background:#E8EDF7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;">
                                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#0039A6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                        </svg>
                                    </div>
                                </td>
                            </tr>

                            <!-- Title -->
                            <tr>
                                <td align="center" style="padding-bottom:8px;">
                                    <h1 style="margin:0;font-size:24px;font-weight:800;color:#001F6D;letter-spacing:-0.5px;">
                                        Verifica tu correo electrónico
                                    </h1>
                                </td>
                            </tr>

                            <!-- Subtitle -->
                            <tr>
                                <td align="center" style="padding-bottom:25px;">
                                    <p style="margin:0;font-size:16px;color:#8A9AB5;line-height:1.6;">
                                        Hola <strong style="color:#0039A6;">{{ $user->name }}</strong>,<br>
                                        ya casi estás listo para empezar.
                                    </p>
                                </td>
                            </tr>

                            <!-- Divider -->
                            <tr>
                                <td style="padding-bottom:25px;">
                                    <div style="height:1px;background:#E8EDF7;width:100%;"></div>
                                </td>
                            </tr>

                            <!-- Body -->
                            <tr>
                                <td style="padding-bottom:30px;">
                                    <p style="margin:0 0 12px;font-size:15px;color:#555;line-height:1.7;">
                                        Gracias por registrarte en <strong style="color:#001F6D;">VeloStudio</strong>.
                                        Para activar tu cuenta y acceder a todos los beneficios, solo tenés que
                                        confirmar tu dirección de correo haciendo clic en el botón de abajo.
                                    </p>
                                    <p style="margin:0;font-size:15px;color:#555;line-height:1.7;">
                                        Este enlace expira en <strong style="color:#E65100;">60 minutos</strong>.
                                    </p>
                                </td>
                            </tr>

                            <!-- Button -->
                            <tr>
                                <td align="center" style="padding-bottom:30px;">
                                    <a href="{{ $verificationUrl }}"
                                       style="display:inline-block;background:#0039A6;color:#FFFFFF;font-size:16px;font-weight:700;text-decoration:none;padding:14px 40px;border-radius:10px;letter-spacing:0.5px;transition:background 0.2s;">
                                        Verificar mi correo
                                    </a>
                                </td>
                            </tr>

                            <!-- Divider -->
                            <tr>
                                <td style="padding-bottom:25px;">
                                    <div style="height:1px;background:#E8EDF7;width:100%;"></div>
                                </td>
                            </tr>

                            <!-- Footer note -->
                            <tr>
                                <td>
                                    <p style="margin:0;font-size:13px;color:#8A9AB5;line-height:1.6;text-align:center;">
                                        Si no creaste una cuenta en VeloStudio, podés ignorar este correo.
                                        <br>
                                        Si el botón no funciona, copiá y pegá este enlace en tu navegador:
                                    </p>
                                    <p style="margin:8px 0 0;font-size:12px;color:#8A9AB5;word-break:break-all;text-align:center;">
                                        <span style="background:#F4F6FB;padding:6px 12px;border-radius:6px;display:inline-block;">
                                            {{ $verificationUrl }}
                                        </span>
                                    </p>
                                </td>
                            </tr>

                        </table>
                    </td>
                </tr>

                <!-- Bottom Footer -->
                <tr>
                    <td align="center" style="padding:30px 0 10px;">
                        <p style="margin:0 0 6px;font-size:13px;color:#8A9AB5;">
                            © {{ date('Y') }} VeloStudio. Todos los derechos reservados.
                        </p>
                        <p style="margin:0;font-size:13px;color:#8A9AB5;">
                            Este es un correo automático, por favor no responder.
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>

</body>
</html>
