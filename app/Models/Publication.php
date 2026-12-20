<?php

namespace App\Models;

use Database\Factories\PublicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * A study, report, position paper, legal text or map published by the Center,
 * managed from the admin panel and listed under "Knowledge & Publications".
 *
 * @property int $id
 * @property string $type
 * @property string $title_ar
 * @property ?string $title_en
 * @property ?string $cover_url
 * @property string $url
 * @property Carbon $published_on
 * @property bool $is_published
 */
class Publication extends Model
{
    /** @use HasFactory<PublicationFactory> */
    use HasFactory;

    public const TYPE_STUDY = 'study';

    public const TYPE_POSITION_PAPER = 'position_paper';

    public const TYPE_LEGISLATION = 'legislation';

    public const TYPE_MAP = 'map';

    /** The four knowledge categories shown on the site, in display order. */
    public const TYPES = [self::TYPE_STUDY, self::TYPE_POSITION_PAPER, self::TYPE_LEGISLATION, self::TYPE_MAP];

    /** @var array<string, string> */
    public const TYPE_LABELS = [
        self::TYPE_STUDY => 'دراسة / تقرير',
        self::TYPE_POSITION_PAPER => 'ورقة موقف',
        self::TYPE_LEGISLATION => 'تشريع بيئي',
        self::TYPE_MAP => 'خريطة / بيانات',
    ];

    protected $fillable = [
        'type',
        'title_ar',
        'title_en',
        'cover_url',
        'url',
        'published_on',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_on' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Marked as published and not dated in the future.
     *
     * @param  Builder<self>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true)->whereDate('published_on', '<=', now());
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeLatestFirst(Builder $query): void
    {
        $query->orderByDesc('published_on')->orderByDesc('id');
    }

    public function title(?string $locale = null): string
    {
        return ($locale ?? app()->getLocale()) === 'en' && filled($this->title_en) ? $this->title_en : $this->title_ar;
    }

    public function typeLabel(): string
    {
        return self::TYPE_LABELS[$this->type] ?? $this->type;
    }

    /**
     * @return array<string, mixed>
     */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'type_label' => $this->typeLabel(),
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'cover_url' => $this->cover_url,
            'url' => $this->url,
            'published_on' => $this->published_on->toDateString(),
            'is_published' => $this->is_published,
            'updated_at' => $this->updated_at?->format('Y-m-d H:i'),
        ];
    }
}
