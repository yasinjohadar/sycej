<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesPanelResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\InitiativeRequest;
use App\Models\Initiative;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Programs and initiatives shown on the home page and the programs page.
 */
class InitiativeController extends Controller implements HasMiddleware
{
    use AuthorizesPanelResource;

    public static function middleware(): array
    {
        return self::panelResourceMiddleware('admin', 'initiatives', false, [
            'admin.initiatives.edit' => ['togglePublish'],
        ]);
    }

    public function index(Request $request): Response
    {
        $query = trim((string) $request->string('query'));
        $status = $request->string('status')->toString();

        $initiatives = Initiative::query()
            ->when($query !== '', fn (Builder $builder) => $builder->where(function (Builder $inner) use ($query) {
                foreach (['title_ar', 'title_en', 'location_ar', 'location_en'] as $column) {
                    $inner->orWhere($column, 'like', "%{$query}%");
                }
            }))
            ->when(in_array($status, Initiative::STATUSES, true), fn (Builder $q) => $q->where('status', $status))
            ->ordered()
            ->paginate(15)
            ->withQueryString()
            ->through(fn (Initiative $initiative) => $initiative->toAdminArray());

        return Inertia::render('Admin/Initiatives/Index', [
            'initiatives' => $initiatives,
            'stats' => [
                'total' => Initiative::query()->count(),
                'published' => Initiative::query()->where('is_published', true)->count(),
                'hidden' => Initiative::query()->where('is_published', false)->count(),
            ],
            'filters' => ['query' => $query, 'status' => $status],
            'statuses' => self::statusOptions(),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Initiatives/Create', ['statuses' => self::statusOptions()]);
    }

    public function store(InitiativeRequest $request): RedirectResponse
    {
        Initiative::query()->create($this->attributes($request));

        return to_route('admin.initiatives.index')->with('success', 'تمت إضافة المبادرة.');
    }

    public function edit(Initiative $initiative): Response
    {
        return Inertia::render('Admin/Initiatives/Edit', [
            'initiative' => $initiative->toAdminArray(),
            'statuses' => self::statusOptions(),
        ]);
    }

    public function update(InitiativeRequest $request, Initiative $initiative): RedirectResponse
    {
        $initiative->update($this->attributes($request));

        return to_route('admin.initiatives.index')->with('success', 'تم تحديث المبادرة.');
    }

    public function destroy(Initiative $initiative): RedirectResponse
    {
        $initiative->delete();

        return back()->with('success', 'تم حذف المبادرة.');
    }

    public function togglePublish(Initiative $initiative): RedirectResponse
    {
        $initiative->update(['is_published' => ! $initiative->is_published]);

        return back()->with('success', $initiative->is_published ? 'أصبحت المبادرة منشورة في الموقع.' : 'تم إخفاء المبادرة من الموقع.');
    }

    /**
     * @return list<array{value: string, label: string}>
     */
    private static function statusOptions(): array
    {
        return array_map(
            fn (string $status) => ['value' => $status, 'label' => Initiative::STATUS_LABELS[$status]],
            Initiative::STATUSES,
        );
    }

    /**
     * Blank optional fields are stored as null rather than empty strings.
     *
     * @return array<string, mixed>
     */
    private function attributes(InitiativeRequest $request): array
    {
        $data = $request->validated();

        foreach (['title_en', 'location_en', 'image_url', 'summary_ar', 'summary_en', 'description_ar', 'description_en'] as $optional) {
            $data[$optional] = filled($data[$optional] ?? null) ? $data[$optional] : null;
        }

        return [
            ...$data,
            'is_published' => $request->boolean('is_published'),
            'sort_order' => (int) ($data['sort_order'] ?? 0),
        ];
    }
}
