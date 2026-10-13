<?php

namespace App\Models;

use App\Support\ImageStorage;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    public const SOURCES = [
        'youtube'  => 'YouTube',
        'facebook' => 'Facebook',
        'fichier'  => 'Fichier vidéo',
    ];

    protected $table = 'videos';

    protected $fillable = [
        'title',
        'description',
        'source',
        'url',
        'file_path',
        'position',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    /**
     * Extrait l'identifiant d'une vidéo YouTube (watch, youtu.be, shorts, embed, live).
     */
    public static function youtubeId(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $pattern = '~(?:youtube(?:-nocookie)?\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/|v/)|youtu\.be/)([A-Za-z0-9_-]{11})~';

        return preg_match($pattern, $url, $m) ? $m[1] : null;
    }

    public static function isFacebookUrl(?string $url): bool
    {
        $host = strtolower((string) parse_url((string) $url, PHP_URL_HOST));

        return $host === 'fb.watch' || $host === 'facebook.com' || str_ends_with($host, '.facebook.com');
    }

    /** URL à mettre dans l'iframe (YouTube / Facebook). */
    protected function embedUrl(): Attribute
    {
        return Attribute::get(function () {
            return match ($this->source) {
                'youtube'  => ($id = self::youtubeId($this->url))
                    ? 'https://www.youtube-nocookie.com/embed/'.$id.'?autoplay=1&rel=0'
                    : null,
                'facebook' => 'https://www.facebook.com/plugins/video.php?href='.rawurlencode($this->url).'&show_text=false&autoplay=true',
                default    => null,
            };
        });
    }

    /** URL du fichier vidéo hébergé sur le site. */
    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn () => ImageStorage::url($this->file_path));
    }

    /** Miniature (disponible uniquement pour YouTube). */
    protected function thumbnailUrl(): Attribute
    {
        return Attribute::get(function () {
            $id = $this->source === 'youtube' ? self::youtubeId($this->url) : null;

            return $id ? 'https://i.ytimg.com/vi/'.$id.'/hqdefault.jpg' : null;
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)->orderBy('position')->latest();
    }
}
