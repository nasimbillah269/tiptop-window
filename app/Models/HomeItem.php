<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Homepage content edited from Admin > Theme Setting.
 */
class HomeItem extends Model
{
    public const SECTIONS = [
        'hero'     => 'Hero Slider',
        'category' => 'Product Types',
        'video'    => 'Video Gallery',
        'banner'   => 'Two-Image Banner',
    ];

    /** Sections that hold a fixed number of items. */
    public const LIMITS = [
        'banner' => 2,
    ];

    protected $fillable = ['section', 'title', 'image', 'youtube', 'sort', 'status'];

    protected $casts = ['status' => 'boolean'];

    public function scopeSection($q, string $section)
    {
        return $q->where('section', $section)->orderBy('sort')->orderBy('id');
    }

    public function scopeActive($q)
    {
        return $q->where('status', true);
    }

    public function imageUrl(): string
    {
        return asset($this->image ?: 'media/no-image.png');
    }

    /** Pull the video ID out of a YouTube link (or accept a bare ID). */
    public static function youtubeId(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', $value, $m)) {
            return $m[1];
        }
        return preg_match('~^[A-Za-z0-9_-]{11}$~', $value) ? $value : null;
    }
}
