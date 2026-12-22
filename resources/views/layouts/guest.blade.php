<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">

    {{-- Textes repris du site en ligne (page de connexion). Style aligné sur le site public (DESIGN.md §6.17). --}}
    <title>{{ $attributes->has('title') ? $attributes->get('title').' – ' : '' }}TOP INFO</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-topinfo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/auth.css', 'resources/js/auth.js'])
</head>
<body class="auth-body antialiased">
    <div class="min-h-screen flex">
        {{-- Panneau de marque (ordinateur) --}}
        <aside class="auth-brand hidden lg:flex lg:w-1/2" data-constellation>
            <div class="auth-brand-grid" aria-hidden="true"></div>
            <div class="auth-brand-glow" aria-hidden="true"></div>
            <div class="auth-brand-inner">
                <a href="{{ url('/') }}" class="auth-logo" aria-label="TOP INFO — retour au site">
                    <img src="{{ asset('images/logo-topinfo.png') }}" alt="TOP INFO">
                </a>
                <span class="auth-kicker">Espace d'administration</span>
                <h1 class="auth-title">TOP INFO</h1>
                <p class="auth-lead">Espace d'administration du site. Gérez vos services, projets, partenaires, actualités et la page SFEC.</p>
                <dl class="auth-stats">
                    <div><dt>Ans d'expérience</dt><dd>10+</dd></div>
                    <div><dt>Clients satisfaits</dt><dd>50+</dd></div>
                    <div><dt>Intégration</dt><dd>SFEC</dd></div>
                </dl>
            </div>
        </aside>

        {{-- Formulaire --}}
        <main class="auth-main flex-1 flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="auth-back">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 18l-6-6 6-6"/></svg>
                Retour au site
            </a>

            <div class="w-full max-w-md">
                <div class="text-center lg:hidden mb-8">
                    <a href="{{ url('/') }}" class="auth-logo auth-logo--sm" aria-label="TOP INFO — retour au site">
                        <img src="{{ asset('images/logo-topinfo.png') }}" alt="TOP INFO">
                    </a>
                </div>

                <div class="auth-card">
                    {{ $slot }}
                </div>

                <p class="auth-copy">&copy; {{ date('Y') }} TOP INFO. Tous droits réservés.</p>
            </div>
        </main>
    </div>
</body>
</html>
