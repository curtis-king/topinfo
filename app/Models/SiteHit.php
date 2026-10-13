<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Page vue ou action d'un visiteur sur le site public (voir App\Support\VisitTracker).
 */
class SiteHit extends Model
{
    public const UPDATED_AT = null;

    /** Actions suivies sur le site public, avec leur libellé dans le back-office. */
    public const EVENTS = [
        'audit_whatsapp' => 'Demandes d\'audit (WhatsApp)',
        'demo_click'     => 'Clics « démo / devis » produits',
        'tel_click'      => 'Clics sur un numéro de téléphone',
    ];

    /** Pages publiques suivies, avec leur libellé. */
    public const PAGES = [
        '/'     => 'Accueil',
        '/sfec' => 'Page SFEC',
    ];

    protected $table = 'site_hits';

    protected $fillable = [
        'type',
        'name',
        'label',
        'visitor',
        'source',
        'device',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
