<?php

namespace App\Models;

use App\Models\Concerns\AuditsChanges;
use App\Services\Storage\AppStorageManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SiteSetting extends Model
{
    use AuditsChanges;

    protected $fillable = [
        'site_name',
        'site_name_en',
        'tagline',
        'logo_path',
        'favicon_path',
        'primary_whatsapp',
        'whatsapp_float_enabled',
        'whatsapp_float_message',
        'email',
        'phone',
        'address',
        'address_en',
        'website',
        'footer_text',
        'home_issues',
    ];

    protected function casts(): array
    {
        return [
            'whatsapp_float_enabled' => 'boolean',
            'home_issues' => 'array',
        ];
    }

    public static function current(): self
    {
        /*
         * Empty search array, not ['id' => 1]: this is a singleton table, so "the
         * first row" is the right lookup, and passing `id` mass-assigned a column
         * that is not fillable — silently discarded before, an exception under
         * Model::shouldBeStrict.
         */
        return static::query()->firstOrCreate(
            [],
            [
                'site_name' => config('app.name', 'لوحة التحكم'),
                'site_name_en' => config('app.name', 'Admin'),
            ]
        );
    }

    /**
     * Picture and linked blog category for every home page issue card, keyed by card.
     *
     * @return array<string, array{image_url: ?string, blog_category_id: ?int}>
     */
    public function homeIssues(): array
    {
        $stored = is_array($this->home_issues) ? $this->home_issues : [];
        $issues = [];

        foreach (config('frontend.home_issues') as $key) {
            $issues[$key] = [
                'image_url' => filled($stored[$key]['image_url'] ?? null) ? (string) $stored[$key]['image_url'] : null,
                'blog_category_id' => filled($stored[$key]['blog_category_id'] ?? null) ? (int) $stored[$key]['blog_category_id'] : null,
            ];
        }

        return $issues;
    }

    public function logoUrl(): ?string
    {
        return $this->resolvePublicPath($this->logo_path);
    }

    public function faviconUrl(): ?string
    {
        return $this->resolvePublicPath($this->favicon_path);
    }

    private function resolvePublicPath(?string $path): ?string
    {
        if (! filled($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return app(AppStorageManager::class)->url('site', $path);
    }

    /**
     * @return array<string, mixed>
     */
    public function toAdminArray(): array
    {
        return [
            'id' => $this->id,
            'site_name' => $this->site_name,
            'site_name_en' => $this->site_name_en,
            'tagline' => $this->tagline,
            'logo_path' => $this->logo_path,
            'logo_url' => $this->logoUrl(),
            'favicon_path' => $this->favicon_path,
            'favicon_url' => $this->faviconUrl(),
            'primary_whatsapp' => $this->primary_whatsapp,
            'whatsapp_float_enabled' => $this->whatsapp_float_enabled ?? true,
            'whatsapp_float_message' => $this->whatsapp_float_message,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'address_en' => $this->address_en,
            'website' => $this->website,
            'footer_text' => $this->footer_text,
        ];
    }

    /**
     * Public payload for Inertia share / frontend.
     *
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        return [
            'site_name' => $this->site_name,
            'site_name_en' => $this->site_name_en,
            'tagline' => $this->tagline,
            'logo_url' => $this->logoUrl(),
            'favicon_url' => $this->faviconUrl(),
            'primary_whatsapp' => $this->primary_whatsapp,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'footer_text' => $this->footer_text,
        ];
    }
}
