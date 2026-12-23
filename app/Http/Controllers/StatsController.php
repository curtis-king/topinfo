<?php

namespace App\Http\Controllers;

use App\Models\SiteHit;
use App\Support\VisitTracker;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class StatsController extends Controller
{
    private const TZ = 'Africa/Brazzaville';

    public const PERIODS = [7, 30, 90];

    /** Statistiques du back-office. */
    public function index(Request $request)
    {
        $days = in_array((int) $request->query('jours'), self::PERIODS, true) ? (int) $request->query('jours') : 30;

        return view('stats.index', ['days' => $days, 'previous' => self::previous($days)] + self::summary($days));
    }

    /**
     * Visites et pages vues de la période précédente de même durée (pour comparer).
     */
    public static function previous(int $days): array
    {
        $now = CarbonImmutable::now(self::TZ);
        $to = $now->startOfDay()->subDays($days - 1);
        $from = $to->subDays($days);

        $views = SiteHit::query()
            ->where('type', 'view')
            ->where('created_at', '>=', $from->utc())
            ->where('created_at', '<', $to->utc())
            ->toBase()
            ->get(['visitor', 'created_at']);

        $visits = $views
            ->groupBy(fn ($h) => CarbonImmutable::parse($h->created_at, 'UTC')->setTimezone(self::TZ)->toDateString())
            ->sum(fn (Collection $d) => $d->pluck('visitor')->unique()->count());

        return ['visits' => $visits, 'pageViews' => $views->count()];
    }

    /**
     * Chiffres clés sur une période (utilisé aussi par le tableau de bord).
     */
    public static function summary(int $days = 30): array
    {
        $now = CarbonImmutable::now(self::TZ);
        $from = $now->startOfDay()->subDays($days - 1);

        // Lecture brute (sans objets Eloquent) pour rester léger
        $hits = SiteHit::query()
            ->where('created_at', '>=', $from->utc())
            ->toBase()
            ->get(['type', 'name', 'label', 'visitor', 'source', 'device', 'created_at'])
            ->each(function ($h) {
                $h->day = CarbonImmutable::parse($h->created_at, 'UTC')->setTimezone(self::TZ)->toDateString();
            });

        $views = $hits->where('type', 'view');
        $events = $hits->where('type', 'event');

        // Une visite = un visiteur sur une journée
        $visitsPerDay = $views->groupBy('day')->map(fn (Collection $d) => $d->pluck('visitor')->unique()->count());
        $viewsPerDay = $views->countBy('day');

        $chart = [];
        for ($d = $from; $d->lte($now); $d = $d->addDay()) {
            $key = $d->toDateString();
            $chart[] = [
                'date'   => $d,
                'visits' => $visitsPerDay[$key] ?? 0,
                'views'  => $viewsPerDay[$key] ?? 0,
            ];
        }

        return [
            'visitsToday'    => $visitsPerDay[$now->toDateString()] ?? 0,
            'visits'         => array_sum(array_column($chart, 'visits')),
            'pageViews'      => $views->count(),
            'chart'          => $chart,
            'pages'          => self::ranking($views, 'name')
                ->mapWithKeys(fn ($n, $path) => [SiteHit::PAGES[$path] ?? $path => $n]),
            'sources'        => self::ranking($views->where('source', '!=', 'Navigation interne'), 'source'),
            'devices'        => self::ranking($views, 'device'),
            'events'         => collect(SiteHit::EVENTS)->map(fn ($label, $name) => $events->where('name', $name)->count()),
            'demoByProduct'  => self::ranking($events->where('name', 'demo_click'), 'label'),
            'auditByProduct' => self::ranking($events->where('name', 'audit_whatsapp'), 'label'),
        ];
    }

    /** Actions envoyées par le site public (clic téléphone, demande d'audit…). */
    public function event(Request $request)
    {
        $data = $request->validate([
            'name'  => ['required', Rule::in(array_keys(SiteHit::EVENTS))],
            'label' => 'nullable|string|max:80',
        ]);

        VisitTracker::record($request, 'event', $data['name'], $data['label'] ?? null);

        return response()->noContent();
    }

    private static function ranking(Collection $hits, string $field): Collection
    {
        return $hits->countBy(fn ($h) => $h->{$field} ?: 'Non précisé')->sortDesc();
    }
}
