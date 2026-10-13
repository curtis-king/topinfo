@php
    $maxVisits = max(1, max(array_column($chart, 'visits')));
    $labelEvery = $days > 30 ? 14 : ($days > 7 ? 5 : 1);
    $periodLabel = $days === 7 ? '7 derniers jours' : $days.' derniers jours';
    $audits = $events['audit_whatsapp'] ?? 0;
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Statistiques du site</h2>
                <p class="text-sm text-gray-500">Accueil et page SFEC — {{ $periodLabel }}</p>
            </div>
            <div class="flex items-center gap-2">
                @foreach(\App\Http\Controllers\StatsController::PERIODS as $p)
                    <a href="{{ route('stats.index', ['jours' => $p]) }}"
                        class="px-3 py-1.5 rounded-lg text-sm font-medium transition-colors {{ $p === $days ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                        {{ $p }} j
                    </a>
                @endforeach
            </div>
        </div>
    </x-slot>

    <div class="px-4 sm:px-6 lg:px-8 py-6 space-y-6">

        {{-- Chiffres clés --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['Visites aujourd\'hui', $visitsToday, 'Depuis minuit'],
                ['Visites', $visits, $periodLabel],
                ['Pages vues', $pageViews, $periodLabel],
                ['Demandes d\'audit', $audits, 'Envoyées vers WhatsApp'],
            ] as [$title, $value, $hint])
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">{{ $title }}</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($value, 0, ',', ' ') }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $hint }}</p>
                </div>
            @endforeach
        </div>

        {{-- Graphique jour par jour --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-900">Visites par jour</h3>
                <span class="text-xs text-gray-400">Survolez une barre pour le détail</span>
            </div>
            <div class="flex gap-1" style="height:180px;align-items:flex-end">
                @foreach($chart as $day)
                    <div class="flex-1 h-full flex" style="align-items:flex-end" title="{{ $day['date']->format('d/m/Y') }} : {{ $day['visits'] }} visite(s), {{ $day['views'] }} page(s) vue(s)">
                        <div class="w-full rounded-t" style="height:{{ $day['visits'] ? max(3, round($day['visits'] / $maxVisits * 100)) : 1 }}%;background:{{ $day['visits'] ? '#2563EB' : '#e5e7eb' }}"></div>
                    </div>
                @endforeach
            </div>
            <div class="flex gap-1 mt-2">
                @foreach($chart as $i => $day)
                    <div class="flex-1 text-xs text-gray-400 text-center" style="min-width:0;white-space:nowrap;overflow:visible">
                        {{ ($i % $labelEvery === 0 || $loop->last) ? $day['date']->format('d/m') : '' }}
                    </div>
                @endforeach
            </div>
        </div>

        @php
            $blocks = [
                ['Pages les plus vues', $pages, 'pages vues'],
                ['Provenance des visiteurs', $sources, 'pages vues'],
                ['Appareils', $devices, 'pages vues'],
            ];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @foreach($blocks as [$title, $rows, $unit])
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ $title }}</h3>
                    @if($rows->isEmpty())
                        <p class="text-sm text-gray-400">Pas encore de données.</p>
                    @else
                        @php $max = max(1, $rows->max()); @endphp
                        <div class="space-y-4">
                            @foreach($rows->take(8) as $label => $count)
                                <div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-gray-700 truncate">{{ ucfirst($label) }}</span>
                                        <span class="font-semibold text-gray-900">{{ $count }}</span>
                                    </div>
                                    <div class="mt-1 rounded-full bg-gray-100" style="height:6px">
                                        <div class="rounded-full" style="height:6px;width:{{ round($count / $max * 100) }}%;background:#2563EB"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Actions des visiteurs --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Actions des visiteurs</h3>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @foreach(\App\Models\SiteHit::EVENTS as $name => $label)
                    <div class="p-3 rounded-xl bg-gray-50">
                        <p class="text-sm font-medium text-gray-500">{{ $label }}</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $events[$name] ?? 0 }}</p>
                        @php $detail = ['audit_whatsapp' => $auditByProduct, 'demo_click' => $demoByProduct][$name] ?? collect(); @endphp
                        @if($detail->isNotEmpty())
                            <div class="mt-3 pt-3 border-t border-gray-100 space-y-1">
                                @foreach($detail as $product => $count)
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-gray-500">{{ $product }}</span>
                                        <span class="font-semibold text-gray-700">{{ $count }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <p class="text-xs text-gray-400">
            Une visite = une personne sur une journée. Les robots et les membres connectés au back-office ne sont pas comptés.
            Aucune adresse IP n'est conservée. Les données de plus de 13 mois sont supprimées automatiquement.
        </p>
    </div>
</x-app-layout>
