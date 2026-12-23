<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="robots" content="noindex">

        <title>Back-office – TOP INFO</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo-topinfo.png') }}">

        {{-- Mêmes polices que le site public (DESIGN.md §3) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/app.js', 'resources/js/admin.js'])
    </head>
    <body class="adm-body antialiased" x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false">
        <a href="#adm-main" class="adm-skip">Aller au contenu</a>

        @include('layouts.navigation')

        <div class="adm-shell">
            {{-- Barre mobile : menu + logo (le titre de la page reste dans l'en-tête, sans chevauchement) --}}
            <div class="adm-mobilebar">
                <button type="button" class="adm-burger" @click="sidebarOpen = true" aria-label="Ouvrir le menu" :aria-expanded="sidebarOpen">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <a href="{{ route('dashboard') }}" class="adm-mobilebar-brand">
                    <img src="{{ asset('images/opt/logo-topinfo-mark.webp') }}" alt="" width="239" height="310">
                    <span>Back-office</span>
                </a>
                <a href="{{ url('/') }}" target="_blank" rel="noopener" class="adm-mobilebar-site" aria-label="Voir le site (nouvel onglet)">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5"/></svg>
                </a>
            </div>

            @isset($header)
                <header class="adm-header">
                    <div class="adm-header-inner">
                        <div class="adm-header-slot">{{ $header }}</div>
                        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="adm-viewsite">
                            Voir le site
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 01-1 1H5a1 1 0 01-1-1V7a1 1 0 011-1h5"/></svg>
                        </a>
                    </div>
                </header>
            @endisset

            <main id="adm-main" class="adm-main">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
