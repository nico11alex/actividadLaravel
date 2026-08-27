<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'VeloStudio') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@700;800;900&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
</head>
<body>

    <div class="auth-wrapper">

        {{-- ── PANEL IZQUIERDO: MARCA ── --}}
        <div class="auth-brand">

            {{-- Logo --}}
            <a href="{{ url('/')  }}" class="brand-logo-link">
                <svg width="44" height="44" viewBox="0 0 48 48" fill="none">
                    <circle cx="24" cy="24" r="22" fill="#4DA3FF" opacity=".15"/>
                    <circle cx="11" cy="33" r="9"  fill="none" stroke="#4DA3FF" stroke-width="3"/>
                    <circle cx="37" cy="33" r="9"  fill="none" stroke="#4DA3FF" stroke-width="3"/>
                    <polyline points="16,33 22,18 32,33" fill="none" stroke="white" stroke-width="2.8" stroke-linejoin="round"/>
                    <polyline points="22,18 34,18 37,33" fill="none" stroke="white" stroke-width="2.8" stroke-linejoin="round"/>
                    <line x1="16" y1="33" x2="11" y2="33" stroke="white" stroke-width="2.8" stroke-linecap="round"/>
                    <line x1="32" y1="33" x2="37" y2="33" stroke="white" stroke-width="2.8" stroke-linecap="round"/>
                    <circle cx="24" cy="33" r="3.5" fill="none" stroke="#4DA3FF" stroke-width="2.5"/>
                </svg>
                <span class="brand-logo-text">Velo<span>Studio</span></span>
            </a>

            {{-- Headline central --}}
            <div class="brand-center">
                <p class="brand-eyebrow">Tienda de Bicicletas</p>
                <h1 class="brand-headline">
                    Tu próxima<br>aventura
                    <em>empieza aquí</em>
                </h1>
                <p class="brand-desc">
                    Accede a tu cuenta para gestionar pedidos, guardar favoritos y recibir ofertas exclusivas.
                </p>

                {{-- SVG bici decorativa --}}
                <svg class="brand-bike-svg"
                     viewBox="0 0 400 230" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="90"  cy="160" r="70" fill="none" stroke="white" stroke-width="8"/>
                    <circle cx="310" cy="160" r="70" fill="none" stroke="white" stroke-width="8"/>
                    <polyline points="150,160 188,80 260,160" fill="none" stroke="white" stroke-width="7" stroke-linejoin="round"/>
                    <polyline points="188,80 270,80 310,160"  fill="none" stroke="white" stroke-width="7" stroke-linejoin="round"/>
                    <line x1="150" y1="160" x2="90"  y2="160" stroke="white" stroke-width="7"/>
                    <line x1="260" y1="160" x2="310" y2="160" stroke="white" stroke-width="7"/>
                    <line x1="188" y1="80" x2="184" y2="44" stroke="white" stroke-width="6"/>
                    <rect x="164" y="34" width="40" height="12" rx="6" fill="white"/>
                    <line x1="270" y1="80" x2="274" y2="44" stroke="white" stroke-width="6"/>
                    <line x1="260" y1="44" x2="288" y2="44" stroke="white" stroke-width="6" stroke-linecap="round"/>
                    <circle cx="200" cy="160" r="14" fill="none" stroke="white" stroke-width="6"/>
                </svg>
            </div>

            {{-- Stats footer --}}
            <div class="brand-footer">
                <div class="brand-stats">
                    <div>
                        <div class="brand-stat-num">+500</div>
                        <div class="brand-stat-label">Modelos</div>
                    </div>
                    <div>
                        <div class="brand-stat-num">12</div>
                        <div class="brand-stat-label">Años</div>
                    </div>
                    <div>
                        <div class="brand-stat-num">4.9★</div>
                        <div class="brand-stat-label">Calificación</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── PANEL DERECHO: SLOT (formulario) ── --}}
        <div class="auth-form-panel">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>

    </div>

</body>
</html>
