<?php

namespace App\Models;

use App\Support\ImageStorage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Entreprise chez qui TOP INFO a réalisé l'intégration SFEC.
 */
class ClientSfec extends Model
{
    use HasFactory;

    /** Solutions TOP INFO proposées (mêmes noms que sur la page /sfec). */
    public const SOLUTIONS = [
        'Factura',
        'T-Connector',
        'Terminaux TPE',
        'Applications sur mesure',
    ];

    protected $table = 'clients_sfec';

    protected $fillable = [
        'name',
        'logo',
        'secteur',
        'solution',
        'position',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn () => ImageStorage::url($this->logo));
    }

    /** Initiales affichées quand il n'y a pas de logo. */
    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $words = preg_split('/\s+/', trim($this->name)) ?: [];

            return Str::upper(collect($words)->take(2)->map(fn ($w) => Str::substr($w, 0, 1))->implode(''));
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('position')->orderBy('name');
    }
}
