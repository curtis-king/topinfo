<?php

namespace App\Http\Middleware;

use App\Support\VisitTracker;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Compte une page vue pour les pages publiques (voir VisitTracker).
 */
class CountPageView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $response->getStatusCode() === 200) {
            try {
                VisitTracker::record($request, 'view', '/'.ltrim($request->path(), '/'));
            } catch (\Throwable $e) {
                // Le compteur ne doit jamais empêcher l'affichage de la page
                report($e);
            }
        }

        return $response;
    }
}
