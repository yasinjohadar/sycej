<?php

namespace App\Models;

use Database\Factories\MembershipApplicationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * A membership request sent from the public site and reviewed in the admin panel.
 *
 * @property int $id
 * @property string $category
 * @property string $full_name
 * @property string $email
 * @property string $phone
 * @property string $country
 * @property string $city
 * @property string $qualification
 * @property string $specialization
 * @property int $years_of_experience
 * @property ?string $employer
 * @property string $motivation
 * @property ?string $cv_path
 * @property ?string $cv_original_name
 * @property string $locale
 * @property string $status
 * @property ?string $review_note
 * @property ?int $reviewed_by
 * @property ?Carbon $reviewed_at
 * @property Carbon $consented_at
 * @property Carbon $created_at
 * @property-read ?User $reviewer
 */
class MembershipApplication extends Model
{
    /** @use HasFactory<MembershipApplicationFactory> */
    use HasFactory;

    public const CATEGORY_PROFESSIONAL = 'professional';

    public const CATEGORY_ASSOCIATE = 'associate';

    public const CATEGORY_STUDENT = 'student';

    public const CATEGORY_HONORARY = 'honorary';

    /** Every membership category, in the order the site presents them. */
    public const CATEGORIES = [
        self::CATEGORY_PROFESSIONAL,
        self::CATEGORY_ASSOCIATE,
        self::CATEGORY_STUDENT,
        self::CATEGORY_HONORARY,
    ];

    /** Honorary membership is granted by the board, so the public form never offers it. */
    public const APPLICABLE_CATEGORIES = [
        self::CATEGORY_PROFESSIONAL,
        self::CATEGORY_ASSOCIATE,
        self::CATEGORY_STUDENT,
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [self::STATUS_PENDING, self::STATUS_ACCEPTED, self::STATUS_REJECTED];

    /** Private disk the CV files are kept on; never publicly reachable. */
    public const CV_DISK = 'local';

    public const CV_DIRECTORY = 'membership-applications';

    /** @var array<string, string> */
    public const CATEGORY_LABELS = [
        self::CATEGORY_PROFESSIONAL => 'العضوية المهنية',
        self::CATEGORY_ASSOCIATE => 'العضوية المشاركة',
        self::CATEGORY_STUDENT => 'العضوية الطلابية',
        self::CATEGORY_HONORARY => 'العضوية الفخرية',
    ];

    /** @var array<string, string> */
    public const STATUS_LABELS = [
        self::STATUS_PENDING => 'قيد المراجعة',
        self::STATUS_ACCEPTED => 'مقبول',
        self::STATUS_REJECTED => 'مرفوض',
    ];

    protected $fillable = [
        'category',
        'full_name',
        'email',
        'phone',
        'country',
        'city',
        'qualification',
        'specialization',
        'years_of_experience',
        'employer',
        'motivation',
        'cv_path',
        'cv_original_name',
        'locale',
        'status',
        'review_note',
        'reviewed_by',
        'reviewed_at',
        'consented_at',
    ];

    protected function casts(): array
    {
        return [
            'years_of_experience' => 'integer',
            'reviewed_at' => 'datetime',
            'consented_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopePending(Builder $query): void
    {
        $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Free-text search across the fields staff usually look someone up by.
     *
     * @param  Builder<self>  $query
     */
    public function scopeSearch(Builder $query, string $term): void
    {
        $term = trim($term);

        if ($term === '') {
            return;
        }

        $query->where(function (Builder $inner) use ($term) {
            foreach (['full_name', 'email', 'phone', 'specialization', 'employer', 'country', 'city'] as $column) {
                $inner->orWhere($column, 'like', "%{$term}%");
            }
        });
    }

    public function categoryLabel(): string
    {
        return self::CATEGORY_LABELS[$this->category] ?? $this->category;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function hasCv(): bool
    {
        return filled($this->cv_path);
    }

    /**
     * @return array<string, mixed>
     */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'category' => $this->category,
            'category_label' => $this->categoryLabel(),
            'full_name' => $this->full_name,
            'email' => $this->email,
            'phone' => $this->phone,
            'country' => $this->country,
            'city' => $this->city,
            'qualification' => $this->qualification,
            'specialization' => $this->specialization,
            'years_of_experience' => $this->years_of_experience,
            'employer' => $this->employer,
            'motivation' => $this->motivation,
            'has_cv' => $this->hasCv(),
            'cv_original_name' => $this->cv_original_name,
            'locale' => $this->locale,
            'status' => $this->status,
            'status_label' => $this->statusLabel(),
            'review_note' => $this->review_note,
            'reviewer' => $this->reviewer?->name,
            'reviewed_at' => $this->reviewed_at?->format('Y-m-d H:i'),
            'consented_at' => $this->consented_at->format('Y-m-d H:i'),
            'created_at' => $this->created_at->format('Y-m-d H:i'),
        ];
    }
}
