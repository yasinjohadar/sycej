<?php

namespace App\Models;

use Database\Factories\InitiativeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A program or initiative of the Center. Only rows an editor approved and marked
 * as published reach the site; nothing is shown as a placeholder.
 *
 * @property int $id
 * @property string $title_ar
 * @property ?string $title_en
 * @property string $location_ar
 * @property ?string $location_en
 * @property string $status
 * @property ?string $image_url
 * @property ?string $summary_ar
 * @property ?string $summary_en
 * @property ?string $description_ar
 * @property ?string $description_en
 * @property bool $is_published
 * @property int $sort_order
 */
class Initiative extends Model
{
    /** @use HasFactory<InitiativeFactory> */
    use HasFactory;

    public const STATUS_PROPOSED = 'proposed';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [self::STATUS_PROPOSED, self::STATUS_IN_PROGRESS, self::STATUS_COMPLETED];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        self::STATUS_PROPOSED => 'مقترحة',
        self::STATUS_IN_PROGRESS => 'قيد التنفيذ',
        self::STATUS_COMPLETED => 'مكتملة',
    ];

    protected $fillable = [
        'title_ar',
        'title_en',
        'location_ar',
        'location_en',
        'status',
        'image_url',
        'summary_ar',
        'summary_en',
        'description_ar',
        'description_en',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * Manual order first, then the most recently added.
     *
     * @param  Builder<self>  $query
     */
    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderByDesc('id');
    }

    /**
     * A text field in the visitor's language, falling back to Arabic when no English was entered.
     */
    public function localized(string $field, ?string $locale = null): ?string
    {
        $english = $this->getAttribute($field.'_en');

        return ($locale ?? app()->getLocale()) === 'en' && filled($english) ? $english : $this->getAttribute($field.'_ar');
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    /**
     * @return array<string, mixed>
     */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'title_ar' => $this->title_ar,
            'title_en' => $this->title_en,
            'location_ar' => $this->location_ar,
            'location_en' => $this->location_en,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'image_url' => $this->image_url,
            'summary_ar' => $this->summary_ar,
            'summary_en' => $this->summary_en,
            'description_ar' => $this->description_ar,
            'description_en' => $this->description_en,
            'is_published' => $this->is_published,
            'sort_order' => $this->sort_order,
            'updated_at' => $this->updated_at?->format('Y-m-d H:i'),
        ];
    }
}
