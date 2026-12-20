<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomeIssuesUpdateRequest;
use App\Http\Requests\Admin\SiteSettingUpdateRequest;
use App\Models\BlogCategory;
use App\Models\SiteSetting;
use App\Models\SocialLink;
use App\Services\Site\SiteSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class SiteSettingController extends Controller implements HasMiddleware
{
    public function __construct(
        private SiteSettingsService $settingsService,
    ) {}

    public static function middleware(): array
    {
        return [
            (new Middleware('permission:admin.site-settings.list|admin.site-settings.edit'))->only(['edit']),
            (new Middleware('permission:admin.site-settings.edit'))->only(['update', 'updateHomeIssues']),
        ];
    }

    public function edit(Request $request): Response
    {
        $setting = SiteSetting::current();
        $socialLinks = SocialLink::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (SocialLink $link) => $link->toAdminArray())
            ->values();

        return Inertia::render('Admin/SiteSettings/Edit', [
            'setting' => $setting->toAdminArray(),
            'socialLinks' => $socialLinks,
            'iconOptions' => config('site.social_icons', []),
            'homeIssues' => $setting->homeIssues(),
            'issueOptions' => collect(config('frontend.home_issues'))
                ->map(fn (string $key) => ['key' => $key, 'title' => $this->issueTitle($key)])
                ->values(),
            'blogCategories' => BlogCategory::query()
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name'])
                ->map(fn (BlogCategory $category) => ['id' => $category->id, 'name' => $category->name]),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ]);
    }

    public function update(SiteSettingUpdateRequest $request): RedirectResponse
    {
        $setting = SiteSetting::current();
        $data = $request->validated();

        $this->settingsService->update(
            $setting,
            $data,
            $request->file('logo'),
            $request->file('favicon'),
        );

        return redirect()
            ->route('admin.site-settings.edit')
            ->with('success', 'تم حفظ إعدادات الموقع بنجاح.');
    }

    /**
     * Pictures and linked blog categories of the home page issue cards.
     */
    public function updateHomeIssues(HomeIssuesUpdateRequest $request): RedirectResponse
    {
        $issues = [];

        foreach (config('frontend.home_issues') as $key) {
            $issue = $request->validated('issues.'.$key) ?? [];
            $issues[$key] = [
                'image_url' => filled($issue['image_url'] ?? null) ? $issue['image_url'] : null,
                'blog_category_id' => filled($issue['blog_category_id'] ?? null) ? (int) $issue['blog_category_id'] : null,
            ];
        }

        SiteSetting::current()->update(['home_issues' => $issues]);

        return redirect()
            ->route('admin.site-settings.edit')
            ->with('success', 'تم حفظ صور وروابط قضايا الصفحة الرئيسية.');
    }

    private function issueTitle(string $key): string
    {
        $item = collect(trans('frontend.home_next.issues.items', [], 'ar'))->firstWhere('key', $key);

        return $item['title'] ?? $key;
    }
}
