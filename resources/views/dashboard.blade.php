@php
    use Illuminate\Support\Carbon;

    $user  = Auth::user();
    $first = explode(' ', trim($user->name))[0];
    $now   = Carbon::now('Africa/Brazzaville');
    $hour  = (int) $now->format('G');
    $hello = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');

    // Dernier ajout d'un type de contenu (« il y a 3 jours »)
    $last = function (string $model) {
        $at = $model::max('created_at');
        return $at ? 'Dernier ajout ' . Carbon::parse($at)->locale('fr')->diffForHumans() : 'Aucun élément pour l\'instant';
    };

    $clientsAll = \App\Models\ClientSfec::count();
    $clientsPub = \App\Models\ClientSfec::where('is_published', true)->count();
    $videosAll  = \App\Models\Video::count();
    $videosPub  = \App\Models\Video::where('is_published', true)->count();

    // Les couleurs des cartes font partie du tableau de bord (choix de l'équipe).
    $cards = [
        ['Services',     \App\Models\services::count(),    $last(\App\Models\services::class),    'services.index',     'services.create',     'emerald', 'services'],
        ['Partenaires',  \App\Models\Partenaires::count(), $last(\App\Models\Partenaires::class), 'partenaires.index',  'partenaires.create',  'violet',  'partenaires'],
        ['Actualités',   \App\Models\actuality::count(),   $last(\App\Models\actuality::class),   'actuality.index',    'actuality.create',    'amber',   'actuality'],
        ['Galerie',      \App\Models\Galerie::count(),     $last(\App\Models\Galerie::class),     'galerie.index',      'galerie.create',      'pink',    'galerie'],
        ['Clients SFEC', $clientsAll, $clientsPub . ' affiché' . ($clientsPub > 1 ? 's' : '') . ' sur la page SFEC', 'clients-sfec.index', 'clients-sfec.create', 'teal', 'clients'],
        ['Vidéos',       $videosAll,  $videosPub . ' publiée' . ($videosPub > 1 ? 's' : '') . ' sur la page SFEC',    'videos.index',       'videos.create',       'red',  'videos'],
        ['Projets',      \App\Models\projects::count(),    'Non affiché sur le site',             'projects.index',     'projects.create',     'blue',    'projects'],
    ];

    $icons = [
        'services'    => '<path d="M10.3 4.3c.4-1.8 2.9-1.8 3.4 0a1.7 1.7 0 002.6 1.1c1.5-.9 3.3.8 2.4 2.4a1.7 1.7 0 001 2.5c1.8.5 1.8 3 0 3.4a1.7 1.7 0 00-1 2.6c.9 1.5-.9 3.3-2.4 2.4a1.7 1.7 0 00-2.6 1c-.5 1.8-3 1.8-3.4 0a1.7 1.7 0 00-2.5-1c-1.6.9-3.3-.9-2.4-2.4a1.7 1.7 0 00-1.1-2.6c-1.8-.4-1.8-2.9 0-3.4a1.7 1.7 0 001.1-2.5c-.9-1.6.8-3.3 2.4-2.4a1.7 1.7 0 002.5-1.1z"/><circle cx="12" cy="12" r="3"/>',
        'partenaires' => '<path d="M17 20v-1a4 4 0 00-4-4H7a4 4 0 00-4 4v1"/><circle cx="10" cy="8" r="4"/><path d="M21 20v-1a4 4 0 00-3-3.9M16 4.1a4 4 0 010 7.8"/>',
        'actuality'   => '<path d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2M7 16h6M7 8h6v4H7z"/>',
        'galerie'     => '<rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-9 9"/>',
        'clients'     => '<path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16M3 21h18M9 7h1M9 11h1M14 7h1M14 11h1M10 21v-5h4v5"/>',
        'videos'      => '<path d="M15 10l4.6-2.3A1 1 0 0121 8.6v6.8a1 1 0 01-1.4.9L15 14"/><rect x="3" y="6" width="12" height="12" rx="2"/>',
        'projects'    => '<path d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>',
    ];

    $stats  = \App\Http\Controllers\StatsController::summary(7);
    $max    = max(1, max(array_column($stats['chart'], 'visits')));
    $audits = $stats['events']['audit_whatsapp'] ?? 0;
    $calls  = $stats['events']['tel_click'] ?? 0;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div>
            <h2>Tableau de bord</h2>
            <p class="text-sm">{{ ucfirst($now->locale('fr')->translatedFormat('l j F Y')) }}</p>
        </div>
    </x-slot>

    <div class="dash">
        {{-- Accueil --}}
        <section class="dash-hello" data-adm-reveal>
            <div class="dash-hello-text">
                <span class="dash-kicker">◆ Back-office TOP INFO</span>
                <h1>{{ $hello }}, {{ $first }} 👋</h1>
                <p>Voici l'état du site aujourd'hui. Ajoutez un contenu en un clic :</p>
            </div>
            <div class="dash-quick">
                <a href="{{ route('partenaires.create') }}" class="dash-chip"><span>+</span> Partenaire</a>
                <a href="{{ route('galerie.create') }}" class="dash-chip"><span>+</span> Photo</a>
                <a href="{{ route('actuality.create') }}" class="dash-chip"><span>+</span> Actualité</a>
                <a href="{{ route('clients-sfec.create') }}" class="dash-chip dash-chip--sfec"><span>+</span> Client SFEC</a>
                <a href="{{ route('videos.create') }}" class="dash-chip"><span>+</span> Vidéo</a>
            </div>
        </section>

        {{-- Cartes de contenu --}}
        <section class="dash-cards" data-adm-stagger aria-label="Contenus du site">
            @foreach($cards as [$label, $count, $meta, $index, $create, $color, $icon])
                <article class="dash-card dash-card--{{ $color }}">
                    <a href="{{ route($index) }}" class="dash-card-link" aria-label="{{ $label }} : {{ $count }}"></a>
                    <div class="dash-card-top">
                        <span class="dash-card-ic">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$icon] !!}</svg>
                        </span>
                        <a href="{{ route($create) }}" class="dash-card-add" title="Ajouter" aria-label="Ajouter : {{ $label }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                        </a>
                    </div>
                    <p class="dash-card-label">{{ $label }}</p>
                    <p class="dash-card-count" data-count="{{ $count }}">{{ $count }}</p>
                    <p class="dash-card-meta">{{ $meta }}</p>
                    <span class="dash-card-go" aria-hidden="true">Voir <i>→</i></span>
                </article>
            @endforeach
        </section>

        <div class="dash-row">
            {{-- Visites --}}
            <section class="dash-panel dash-visits" data-adm-reveal>
                <header class="dash-panel-head">
                    <div>
                        <span class="dash-kicker">Fréquentation</span>
                        <h3>Visites des 7 derniers jours</h3>
                    </div>
                    <a href="{{ route('stats.index') }}" class="dash-more">Toutes les statistiques <i>→</i></a>
                </header>

                <div class="dash-kpis">
                    <div><small>Aujourd'hui</small><strong data-count="{{ $stats['visitsToday'] }}">{{ $stats['visitsToday'] }}</strong></div>
                    <div><small>7 jours</small><strong data-count="{{ $stats['visits'] }}">{{ $stats['visits'] }}</strong></div>
                    <div><small>Pages vues</small><strong data-count="{{ $stats['pageViews'] }}">{{ $stats['pageViews'] }}</strong></div>
                    <div><small>Appels</small><strong data-count="{{ $calls }}">{{ $calls }}</strong></div>
                    <div class="is-sfec"><small>Audits SFEC</small><strong data-count="{{ $audits }}">{{ $audits }}</strong></div>
                </div>

                @php
                    $dashPoints = collect($stats['chart'])->map(fn ($d) => [
                        'label'  => $d['date']->isSameDay($now) ? "Aujourd'hui" : ucfirst($d['date']->locale('fr')->translatedFormat('l d/m')),
                        'short'  => $d['date']->isSameDay($now) ? 'Auj.' : ucfirst($d['date']->locale('fr')->translatedFormat('D')),
                        'visits' => $d['visits'],
                        'views'  => $d['views'],
                    ])->values()->all();
                @endphp
                <ul class="st-keys dash-keys" aria-label="Légende">
                    <li><i class="st-key st-key--area" style="--c: #2563EB"></i> Visites</li>
                    <li><i class="st-key st-key--line" style="--c: #0E9FB2"></i> Pages vues</li>
                </ul>
                <x-adm.chart.area :points="$dashPoints" :height="170" id="dash-area" />
            </section>

            {{-- Appareils --}}
            <section class="dash-panel dash-devices" data-adm-reveal>
                <header class="dash-panel-head">
                    <div>
                        <span class="dash-kicker">Appareils · 7 jours</span>
                        <h3>Sur quoi nous lit-on ?</h3>
                    </div>
                </header>
                @php $dev = $stats['devices']->mapWithKeys(fn ($n, $k) => [ucfirst($k) => $n])->all(); @endphp
                @if(empty($dev))
                    <p class="st-empty">Pas encore de données.</p>
                @else
                    <x-adm.chart.donut :items="$dev" :colors="['Mobile' => '#2563EB', 'Ordinateur' => '#0E9FB2', 'Tablette' => '#8DB31A']"
                        :center="round(($dev['Mobile'] ?? 0) / max(1, array_sum($dev)) * 100).' %'" caption="sur mobile" />
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
