{{-- Barre latérale du back-office. Groupes : pilotage, contenu du site, SFEC, autres. --}}
<div class="adm-overlay" x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false" x-cloak></div>

<nav class="adm-sidebar" :class="{ 'is-open': sidebarOpen }" aria-label="Menu du back-office">
    <div class="adm-brand">
        <a href="{{ route('dashboard') }}" class="adm-brand-link">
            <span class="adm-brand-logo"><img src="{{ asset('images/opt/logo-topinfo-mark.webp') }}" alt="" width="239" height="310"></span>
            <span class="adm-brand-text">
                <strong>TOP INFO</strong>
                <small>Back-office</small>
            </span>
        </a>
        <button type="button" class="adm-sidebar-close" @click="sidebarOpen = false" aria-label="Fermer le menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    <div class="adm-nav sidebar-scroll" @click="if ($event.target.closest('a')) sidebarOpen = false">
        <p class="adm-nav-label">Pilotage</p>
        <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">Tableau de bord</x-sidebar-link>
        <x-sidebar-link :href="route('stats.index')" :active="request()->routeIs('stats.*')" icon="stats">Statistiques</x-sidebar-link>

        <p class="adm-nav-label">Contenu du site</p>
        <x-sidebar-link :href="route('services.index')" :active="request()->routeIs('services.*')" icon="services">Services</x-sidebar-link>
        <x-sidebar-link :href="route('partenaires.index')" :active="request()->routeIs('partenaires.*')" icon="partenaires">Partenaires</x-sidebar-link>
        <x-sidebar-link :href="route('actuality.index')" :active="request()->routeIs('actuality.*')" icon="actuality">Actualités</x-sidebar-link>
        <x-sidebar-link :href="route('galerie.index')" :active="request()->routeIs('galerie.*')" icon="galerie">Galerie</x-sidebar-link>

        <p class="adm-nav-label"><i class="adm-dot-sfec" aria-hidden="true"></i>Page SFEC</p>
        <x-sidebar-link :href="route('clients-sfec.index')" :active="request()->routeIs('clients-sfec.*')" icon="clients">Clients SFEC</x-sidebar-link>
        <x-sidebar-link :href="route('videos.index')" :active="request()->routeIs('videos.*')" icon="videos">Vidéos</x-sidebar-link>

        <p class="adm-nav-label">Autres</p>
        <x-sidebar-link :href="route('projects.index')" :active="request()->routeIs('projects.*')" icon="projects" hint="Non affiché sur le site">Projets</x-sidebar-link>
    </div>

    <div class="adm-sidebar-foot">
        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="adm-sidebar-site">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/></svg>
            Voir le site public
            <span class="adm-ext" aria-hidden="true">↗</span>
        </a>

        <div x-data="{ profileOpen: false }" class="adm-profile" @click.outside="profileOpen = false">
            <button type="button" @click="profileOpen = !profileOpen" class="adm-profile-btn" :aria-expanded="profileOpen">
                <span class="adm-avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                <span class="adm-profile-text">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->email }}</small>
                </span>
                <svg class="adm-chevron" :class="{ 'rotate-180': profileOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 15l-6-6-6 6"/></svg>
            </button>
            <div class="adm-profile-menu" x-show="profileOpen" x-transition x-cloak>
                <a href="{{ route('profile.edit') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0116 0"/></svg>
                    Mon profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17l5-5-5-5M20 12H9M12 21H6a2 2 0 01-2-2V5a2 2 0 012-2h6"/></svg>
                        Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
