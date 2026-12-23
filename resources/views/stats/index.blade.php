@php
    use App\Http\Controllers\StatsController;
    use App\Models\SiteHit;

    $periodLabel = $days.' derniers jours';
    $labelEvery = $days > 30 ? 14 : ($days > 7 ? 5 : 1);
    $audits = $events['audit_whatsapp'] ?? 0;

    // Couleurs (vérifiées pour les daltoniens) : bleu TOP INFO, turquoise, vert anis ; gris = « autres »
    $blue = '#2563EB'; $teal = '#0E9FB2'; $lime = '#8DB31A'; $gray = '#94A3B8';

    $points = collect($chart)->map(fn ($d) => [
        'label'  => ucfirst($d['date']->locale('fr')->translatedFormat('D d/m')),
        'short'  => $d['date']->format('d/m'),
        'visits' => $d['visits'],
        'views'  => $d['views'],
    ])->values()->all();

    $delta = function (int $cur, int $prev) {
        if ($prev === 0) return null;
        return (int) round(($cur - $prev) / $prev * 100);
    };
    $spark = function (string $key) use ($chart) {
        $vals = array_column($chart, $key);
        $max = max(1, max($vals ?: [0]));
        $n = max(1, count($vals) - 1);
        return collect($vals)->map(fn ($v, $i) => round($i / $n * 100, 2).','.round(30 - $v / $max * 28, 2))->implode(' ');
    };

    $kpis = [
        ['Visites', $visits, $delta($visits, $previous['visits']), $spark('visits'), $blue, 'Une personne sur une journée'],
        ['Pages vues', $pageViews, $delta($pageViews, $previous['pageViews']), $spark('views'), $teal, 'Accueil et page SFEC'],
        ['Aujourd\'hui', $visitsToday, null, null, null, 'Visites depuis minuit'],
        ['Demandes d\'audit', $audits, null, null, null, 'Envoyées sur WhatsApp'],
    ];

    // Appareils et pages : la couleur suit l'élément
    $deviceItems = $devices->mapWithKeys(fn ($n, $k) => [ucfirst($k) => $n])->all();
    $deviceColors = ['Mobile' => $blue, 'Ordinateur' => $teal, 'Tablette' => $lime];
    $pageColors = ['Accueil' => $blue, 'Page SFEC' => $lime];

    // Provenance : 5 premières + « Autres »
    $topSources = $sources->take(5);
    $otherSources = $sources->slice(5)->sum();
    if ($otherSources > 0) $topSources = $topSources->put('Autres', $otherSources);
    $maxSource = max(1, $topSources->max() ?? 1);
    $totalSources = max(1, $sources->sum());

    // Moyenne des visites par jour de la semaine
    $weekNames = [1 => 'Lun.', 2 => 'Mar.', 3 => 'Mer.', 4 => 'Jeu.', 5 => 'Ven.', 6 => 'Sam.', 7 => 'Dim.'];
    $byWeekday = collect($chart)->groupBy(fn ($d) => $d['date']->dayOfWeekIso)
        ->map(fn ($g) => round($g->avg('visits'), 1));
    $week = collect($weekNames)->map(fn ($name, $i) => ['name' => $name, 'avg' => $byWeekday[$i] ?? 0]);
    $weekMax = max(0.1, $week->max('avg'));
    $bestDay = $week->sortByDesc('avg')->keys()->first();

    $eventIcons = [
        'audit_whatsapp' => '<path d="M3 21l1.6-4.7A8.5 8.5 0 1112 20.5a8.4 8.4 0 01-4.3-1.2z"/><path d="M9 10h.01M12 10h.01M15 10h.01"/>',
        'demo_click'     => '<path d="M15 3h6v6M10 14L21 3M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6"/>',
        'tel_click'      => '<path d="M22 16.9v3a2 2 0 01-2.2 2 19.8 19.8 0 01-8.6-3.1 19.5 19.5 0 01-6-6A19.8 19.8 0 012.1 4.2 2 2 0 014.1 2h3a2 2 0 012 1.7c.1.9.4 1.8.7 2.7a2 2 0 01-.5 2.1L8 9.8a16 16 0 006 6l1.3-1.3a2 2 0 012.1-.4c.9.3 1.8.6 2.7.7a2 2 0 011.7 2z"/>',
    ];
    $eventDetails = ['audit_whatsapp' => $auditByProduct, 'demo_click' => $demoByProduct];
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="adm-head">
            <div class="adm-head-text">
                <h2>Statistiques du site</h2>
                <p>Accueil et page SFEC — {{ $periodLabel }}</p>
            </div>
            <nav class="st-period" aria-label="Période">
                @foreach(StatsController::PERIODS as $p)
                    <a href="{{ route('stats.index', ['jours' => $p]) }}" @class(['is-active' => $p === $days]) @if($p === $days) aria-current="page" @endif>{{ $p }} jours</a>
                @endforeach
            </nav>
        </div>
    </x-slot>

    <div class="adm-page st">
        {{-- Chiffres clés --}}
        <section class="st-kpis" data-adm-stagger aria-label="Chiffres clés">
            @foreach($kpis as [$title, $value, $pct, $sparkPts, $color, $hint])
                <article class="st-kpi">
                    <p class="st-kpi-label">{{ $title }}</p>
                    <p class="st-kpi-value" data-count="{{ $value }}">{{ number_format($value, 0, ',', ' ') }}</p>
                    @if($pct !== null)
                        <p class="st-delta {{ $pct >= 0 ? 'is-up' : 'is-down' }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                @if($pct >= 0)<path d="M7 17L17 7M9 7h8v8"/>@else<path d="M7 7l10 10M17 9v8H9"/>@endif
                            </svg>
                            {{ $pct >= 0 ? '+' : '' }}{{ $pct }} %
                            <span>vs les {{ $days }} jours d'avant</span>
                        </p>
                    @else
                        <p class="st-kpi-hint">{{ $hint }}</p>
                    @endif
                    @if($sparkPts)
                        <svg class="st-spark" viewBox="0 0 100 32" preserveAspectRatio="none" aria-hidden="true">
                            <polyline points="{{ $sparkPts }}" fill="none" stroke="{{ $color }}" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linejoin="round" stroke-linecap="round"/>
                        </svg>
                    @endif
                </article>
            @endforeach
        </section>

        {{-- Courbe principale --}}
        <section class="st-panel" data-adm-reveal>
            <header class="st-panel-head">
                <div>
                    <span class="dash-kicker">Fréquentation</span>
                    <h3>Visites et pages vues par jour</h3>
                </div>
                <ul class="st-keys" aria-label="Légende">
                    <li><i class="st-key st-key--area" style="--c: {{ $blue }}"></i> Visites <strong>{{ number_format($visits, 0, ',', ' ') }}</strong></li>
                    <li><i class="st-key st-key--line" style="--c: {{ $teal }}"></i> Pages vues <strong>{{ number_format($pageViews, 0, ',', ' ') }}</strong></li>
                </ul>
            </header>
            <x-adm.chart.area :points="$points" :label-every="$labelEvery" id="st-area" />
            <details class="st-table">
                <summary>Voir les chiffres jour par jour</summary>
                <div class="st-table-scroll">
                    <table>
                        <thead><tr><th scope="col">Jour</th><th scope="col">Visites</th><th scope="col">Pages vues</th></tr></thead>
                        <tbody>
                            @foreach(array_reverse($points) as $p)
                                <tr><td>{{ $p['label'] }}</td><td>{{ $p['visits'] }}</td><td>{{ $p['views'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        </section>

        <div class="st-row st-row--3">
            {{-- Appareils --}}
            <section class="st-panel" data-adm-reveal>
                <header class="st-panel-head"><div><span class="dash-kicker">Appareils</span><h3>Sur quoi nous lit-on ?</h3></div></header>
                @if($devices->isEmpty())
                    <p class="st-empty">Pas encore de données.</p>
                @else
                    <x-adm.chart.donut :items="$deviceItems" :colors="$deviceColors"
                        :center="round(($deviceItems['Mobile'] ?? 0) / max(1, array_sum($deviceItems)) * 100).' %'" caption="sur mobile" />
                @endif
            </section>

            {{-- Pages --}}
            <section class="st-panel" data-adm-reveal>
                <header class="st-panel-head"><div><span class="dash-kicker">Pages</span><h3>Les pages les plus vues</h3></div></header>
                @if($pages->isEmpty())
                    <p class="st-empty">Pas encore de données.</p>
                @else
                    <x-adm.chart.donut :items="$pages->all()" :colors="$pageColors"
                        :center="number_format($pageViews, 0, ',', ' ')" caption="pages vues" />
                @endif
            </section>

            {{-- Jours de la semaine --}}
            <section class="st-panel" data-adm-reveal>
                <header class="st-panel-head"><div><span class="dash-kicker">Rythme</span><h3>Visites moyennes par jour</h3></div></header>
                <div class="st-week" role="img" aria-label="Visites moyennes par jour de la semaine">
                    @foreach($week as $i => $d)
                        <div class="st-week-col {{ $i === $bestDay && $d['avg'] > 0 ? 'is-best' : '' }}" style="--h: {{ max(3, round($d['avg'] / $weekMax * 100)) }}%">
                            <span class="st-week-val">{{ str_replace('.', ',', $d['avg']) }}</span>
                            <i></i>
                            <small>{{ $d['name'] }}</small>
                        </div>
                    @endforeach
                </div>
                @if($week->max('avg') > 0)
                    <p class="st-note">Le jour le plus fréquenté : <strong>{{ ['Lun.' => 'le lundi', 'Mar.' => 'le mardi', 'Mer.' => 'le mercredi', 'Jeu.' => 'le jeudi', 'Ven.' => 'le vendredi', 'Sam.' => 'le samedi', 'Dim.' => 'le dimanche'][$week[$bestDay]['name']] }}</strong>.</p>
                @endif
            </section>
        </div>

        <div class="st-row st-row--2">
            {{-- Provenance --}}
            <section class="st-panel" data-adm-reveal>
                <header class="st-panel-head"><div><span class="dash-kicker">Provenance</span><h3>D'où viennent les visiteurs ?</h3></div></header>
                @if($topSources->isEmpty())
                    <p class="st-empty">Pas encore de données.</p>
                @else
                    <ul class="st-bars">
                        @foreach($topSources as $label => $count)
                            <li @class(['is-other' => $label === 'Autres'])>
                                <span class="st-bars-label">{{ $label }}</span>
                                <span class="st-bars-track"><i style="--w: {{ max(2, round($count / $maxSource * 100)) }}%; --d: {{ $loop->index * 80 }}ms"></i></span>
                                <span class="st-bars-val">{{ number_format($count, 0, ',', ' ') }} <small>{{ round($count / $totalSources * 100) }} %</small></span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            {{-- Actions --}}
            <section class="st-panel" data-adm-reveal>
                <header class="st-panel-head"><div><span class="dash-kicker">Actions</span><h3>Ce que font les visiteurs</h3></div></header>
                <div class="st-actions">
                    @foreach(SiteHit::EVENTS as $name => $label)
                        @php $detail = $eventDetails[$name] ?? collect(); @endphp
                        <article class="st-action {{ $name === 'audit_whatsapp' ? 'is-sfec' : '' }}">
                            <span class="st-action-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $eventIcons[$name] ?? '' !!}</svg></span>
                            <div class="st-action-body">
                                <p>{{ $label }}</p>
                                <strong data-count="{{ $events[$name] ?? 0 }}">{{ $events[$name] ?? 0 }}</strong>
                                @if($detail->isNotEmpty())
                                    <ul>
                                        @foreach($detail as $product => $count)
                                            <li><span>{{ $product }}</span><b>{{ $count }}</b></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        </div>

        <p class="st-foot">
            Une visite = une personne sur une journée. Les robots et les membres connectés au back-office ne sont pas comptés.
            Aucune adresse IP n'est conservée. Les données de plus de 13 mois sont supprimées automatiquement.
        </p>
    </div>
</x-app-layout>
