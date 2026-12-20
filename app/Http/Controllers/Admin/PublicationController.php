<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesPanelResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PublicationRequest;
use App\Models\Publication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Inertia\Inertia;
use Inertia\Response;

/**
 * The Center's publications, shown under "Knowledge & Publications" on the site.
 */
class PublicationController extends Controller implements HasMiddleware
{
    use AuthorizesPanelResource;

    public static function middleware(): array
    {
        return self::panelResourceMiddleware('admin', 'publications', false, [
            'admin.publications.edit' => ['togglePublish'],
        ]);
    }

    public function index(Request $request): Response
    {
        $query = trim((string) $request->string('query'));
        $type = $request->string('type')->toString();

        $publications = Publication::query()
            ->when($query !== '', fn (Builder $builder) => $builder->where(function (Builder $inner) use ($query) {
                $inner->where('title_ar', 'like', "%{$query}%")->orWhere('title_en', 'like', "%{$query}%");
            }))
            ->when(in_array($type, Publication::TYPES, true), fn (Builder $q) => $q->where('type', $type))
            ->latestFirst()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Publication $publication) => $publication->toAdminArray());

        return Inertia::render('Admin/Publications/Index', [
            'publications' => $publications,
            'stats' => [
                'total' => Publication::query()->count(),
                'published' => Publication::query()->where('is_published', true)->count(),
                'hidden' => Publication::query()->where('is_published', false)->count(),
            ],
            'filters' => ['query' => $query, 'type' => $type],
            'types' => self::typeOptions(),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Publications/Create', ['types' => self::typeOptions()]);
    }

    public function store(PublicationRequest $request): RedirectResponse
    {
        Publication::query()->create($this->attributes($request));

        return to_route('admin.publications.index')->with('success', 'تمت إضافة الإصدار.');
    }

    public function edit(Publication $publication): Response
    {
        return Inertia::render('Admin/Publications/Edit', [
            'publication' => $publication->toAdminArray(),
            'types' => self::typeOptions(),
        ]);
    }

    public function update(PublicationRequest $request, Publication $publication): RedirectResponse
    {
        $publication->update($this->attributes($request));

        return to_route('admin.publications.index')->with('success', 'تم تحديث الإصدار.');
    }

    public function destroy(Publication $publication): RedirectResponse
    {
        $publication->delete();

        return back()->with('success', 'تم حذف الإصدار.');
    }

    public function togglePublish(Publication $publication): RedirectResponse
    {
        $publication->update(['is_published' => ! $publication->is_published]);

        return back()->with('success', $publication->is_published ? 'أصبح الإصدار منشوراً في الموقع.' : 'تم إخفاء الإصدار من الموقع.');
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private static function typeOptions(): array
    {
        return array_map(
            fn (string $type) => ['value' => $type, 'label' => Publication::TYPE_LABELS[$type]],
            Publication::TYPES,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function attributes(PublicationRequest $request): array
    {
        $data = $request->validated();

        return [
            ...$data,
            'title_en' => filled($data['title_en'] ?? null) ? $data['title_en'] : null,
            'cover_url' => filled($data['cover_url'] ?? null) ? $data['cover_url'] : null,
            'is_published' => $request->boolean('is_published'),
        ];
    }
}
