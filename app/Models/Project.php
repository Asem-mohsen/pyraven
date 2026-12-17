<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

/**
 * A product shown on /products and /products/{slug}, edited in Filament.
 * Text columns are bilingual (see HasTranslations); sections and specifications
 * are lists whose items hold their own {"en", "ar"} values.
 */
class Project extends Model implements HasMedia
{
    use HasFactory, HasTranslations, InteractsWithMedia;

    public const LOGO = 'project_logo';

    public const COVER = 'project_cover';

    public const GALLERY = 'project_media';

    protected array $translatable = ['name', 'badge', 'category', 'tagline', 'tags', 'description', 'url_label',
        'cta_label', 'why_eyebrow', 'why_title', 'why_body', 'meta_title', 'meta_description'];

    protected $fillable = ['slug', 'name', 'badge', 'category', 'tagline', 'tags', 'description', 'sections',
        'specifications', 'why_eyebrow', 'why_title', 'why_body', 'url', 'url_ar', 'url_label', 'cta_label',
        'github_url', 'meta_title', 'meta_description', 'is_active', 'is_featured', 'order'];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'specifications' => 'array',
        'sections' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('order')->orderBy('id');
    }

    /** Live site / demo link for the current locale. */
    public function localizedUrl(): ?string
    {
        return (app()->getLocale() === 'ar' && $this->url_ar) ? $this->url_ar : $this->url;
    }

    /** Specifications with both a key and a value in the current locale (falls back to English). */
    public function localizedSpecs(): array
    {
        return collect($this->specifications ?? [])
            ->map(fn ($s) => [tr($s['key'] ?? null), tr($s['value'] ?? null)])
            ->filter(fn ($s) => $s[0] !== '' && $s[1] !== '')
            ->values()->all();
    }

    /** Feature cards: label, title, text, points[] in the current locale. */
    public function localizedSections(): array
    {
        $locale = app()->getLocale();

        return collect($this->sections ?? [])->map(fn ($s) => [
            'label' => tr($s['label'] ?? null),
            'title' => tr($s['title'] ?? null),
            'text' => tr($s['text'] ?? null),
            'points' => array_values(array_filter($s['points'][$locale] ?? []) ?: array_filter($s['points']['en'] ?? [])),
        ])->filter(fn ($s) => $s['title'] !== '')->values()->all();
    }

    /** Admin-entered rich text, limited to the tags the editor produces. */
    public function descriptionHtml(): string
    {
        return strip_tags($this->t('description'), '<p><br><strong><b><em><i><u><ul><ol><li><a><h2><h3>');
    }

    public function registerMediaCollections(): void
    {
        $images = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];

        $this->addMediaCollection(self::LOGO)->singleFile()->acceptsMimeTypes($images)->useDisk('public');
        $this->addMediaCollection(self::COVER)->singleFile()->acceptsMimeTypes($images)->useDisk('public');
        $this->addMediaCollection(self::GALLERY)
            ->acceptsMimeTypes([...$images, 'video/mp4', 'video/webm', 'video/ogg'])
            ->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Screenshots are uploaded at 2x (2880px); serve resized WebP copies.
        $this->addMediaConversion('web')
            ->fit(Fit::Max, 1600, 2400)->format('webp')->quality(82)
            ->performOnCollections(self::COVER, self::GALLERY)->nonQueued();

        $this->addMediaConversion('thumb')
            ->fit(Fit::Max, 900, 1400)->format('webp')->quality(80)
            ->performOnCollections(self::COVER, self::GALLERY)->nonQueued();
    }

    /** URL of an image conversion, falling back to the original file. */
    public static function imageUrl(?Media $media, string $conversion = 'web'): ?string
    {
        if (! $media) {
            return null;
        }

        return $media->hasGeneratedConversion($conversion) ? $media->getUrl($conversion) : $media->getUrl();
    }
}
