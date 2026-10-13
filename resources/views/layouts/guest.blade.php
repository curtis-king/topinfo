<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion – TOP INFO</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-gradient-to-br from-brand-blue via-brand-blue-dark to-[#002244]">
            <div class="absolute inset-0 opacity-10">
                <div class="absolute -top-40 -right-40 w-80 h-80 bg-white rounded-full blur-3xl"></div>
                <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-blue-300 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 left-1/3 w-40 h-40 bg-blue-200 rounded-full blur-3xl"></div>
            </div>
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.03"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
            <div class="relative z-10 flex flex-col justify-center items-center w-full px-12">
                <div class="text-center">
                    <div class="mb-8">
                        <div class="bg-white rounded-2xl shadow-lg" style="display:inline-block;padding:14px 22px">
                            <img src="{{ asset('images/logo-topinfo.png') }}" alt="TOP INFO" style="height:72px;width:auto;display:block">
                        </div>
                    </div>
                    <h1 class="text-4xl font-extrabold text-white mb-4 tracking-tight">
                        TOP INFO
                    </h1>
                    <p class="text-lg text-blue-200 max-w-md">
                        Espace d'administration du site. Gérez vos services, projets, partenaires, actualités et la page SFEC.
                    </p>
                    <div class="mt-12 grid grid-cols-3 gap-6 text-center">
                        <div class="p-4 rounded-xl bg-white/5 backdrop-blur-sm border border-white/10">
                            <div class="text-2xl font-bold text-white">10+</div>
                            <div class="text-xs text-blue-200 mt-1">Ans d'expérience</div>
                        </div>
                        <div class="p-4 rounded-xl bg-white/5 backdrop-blur-sm border border-white/10">
                            <div class="text-2xl font-bold text-white">50+</div>
                            <div class="text-xs text-blue-200 mt-1">Clients satisfaits</div>
                        </div>
                        <div class="p-4 rounded-xl bg-white/5 backdrop-blur-sm border border-white/10">
                            <div class="text-2xl font-bold text-white">SFEC</div>
                            <div class="text-xs text-blue-200 mt-1">Intégration</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col justify-center items-center px-4 sm:px-6 lg:px-8 bg-gray-50">
            <div class="w-full max-w-md">
                <div class="text-center lg:hidden mb-8">
                    <a href="/" class="inline-flex items-center gap-2">
                        <x-application-logo class="w-10 h-10 text-brand-blue" />
                        <span class="text-2xl font-bold text-gray-900">TOP INFO</span>
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-8 sm:p-10 border border-gray-100">
                    {{ $slot }}
                </div>

                <p class="text-center text-sm text-gray-400 mt-8">
                    &copy; {{ date('Y') }} TOP INFO. Tous droits réservés.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
