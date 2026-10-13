<?php

namespace App\Support;

use App\Models\SiteHit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Compteur de visites interne, sans service externe ni cookie.
 *
 * - Les robots et les utilisateurs connectés (équipe TOP INFO) ne sont pas comptés.
 * - Aucune IP n'est stockée : le visiteur est identifié par une empreinte (IP + navigateur)
 *   hachée avec la clé de l'application et la date du jour, donc impossible à suivre d'un jour à l'autre.
 */
class VisitTracker
{
    /** Durée de conservation des données, en jours. */
    private const RETENTION_DAYS = 400;

    private const BOT_PATTERN = '/bot|crawl|spider|slurp|scrap|curl|wget|python|httpclient|okhttp|java\/|go-http|headless|lighthouse|pingdom|uptime|monitor|preview|facebookexternalhit|whatsapp|telegram|discord|skype|embedly/i';

    public static function shouldCount(Request $request): bool
    {
        $ua = (string) $request->userAgent();

        if ($ua === '' || preg_match(self::BOT_PATTERN, $ua)) {
            return false;
        }

        // Préchargements du navigateur : ce ne sont pas de vraies visites
        $purpose = strtolower($request->header('Sec-Purpose', $request->header('Purpose', '')));
        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'prerender')) {
            return false;
        }

        return ! Auth::check();
    }

    public static function record(Request $request, string $type, string $name, ?string $label = null): void
    {
        if (! self::shouldCount($request)) {
            return;
        }

        SiteHit::create([
            'type'    => $type,
            'name'    => mb_substr($name, 0, 80),
            'label'   => $label !== null ? mb_substr($label, 0, 80) : null,
            'visitor' => self::visitor($request),
            'source'  => $type === 'view' ? self::source($request) : null,
            'device'  => self::device($request),
        ]);

        // Nettoyage occasionnel des anciennes données (environ 1 enregistrement sur 200)
        if (random_int(1, 200) === 1) {
            SiteHit::where('created_at', '<', now()->subDays(self::RETENTION_DAYS))->delete();
        }
    }

    public static function visitor(Request $request): string
    {
        $seed = $request->ip().'|'.$request->userAgent().'|'.now()->toDateString();

        return substr(hash_hmac('sha256', $seed, (string) config('app.key')), 0, 16);
    }

    public static function device(Request $request): string
    {
        $ua = (string) $request->userAgent();

        if (preg_match('/iPad|Tablet/i', $ua)) {
            return 'tablette';
        }

        return preg_match('/Mobi|Android|iPhone/i', $ua) ? 'mobile' : 'ordinateur';
    }

    /** Provenance de la visite : moteur de recherche, réseau social, autre site ou accès direct. */
    public static function source(Request $request): string
    {
        $referer = (string) $request->headers->get('referer');
        $host = strtolower((string) parse_url($referer, PHP_URL_HOST));

        if ($host === '' || $host === strtolower($request->getHost())) {
            return $referer === '' ? 'Accès direct' : 'Navigation interne';
        }

        $host = preg_replace('/^(www|m|l|lm|mobile)\./', '', $host);

        return match (true) {
            str_contains($host, 'google')                                  => 'Google',
            str_contains($host, 'bing')                                    => 'Bing',
            str_contains($host, 'facebook') || $host === 'fb.com'          => 'Facebook',
            str_contains($host, 'whatsapp') || $host === 'wa.me'           => 'WhatsApp',
            str_contains($host, 'instagram')                               => 'Instagram',
            str_contains($host, 'linkedin') || $host === 'lnkd.in'         => 'LinkedIn',
            $host === 't.co' || str_contains($host, 'twitter') || $host === 'x.com' => 'X (Twitter)',
            str_contains($host, 'youtube')                                 => 'YouTube',
            default                                                        => mb_substr($host, 0, 60),
        };
    }
}
