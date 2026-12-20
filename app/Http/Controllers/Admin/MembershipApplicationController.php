<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesPanelResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MembershipApplicationReviewRequest;
use App\Models\MembershipApplication;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Membership applications sent from the public site: review, accept or reject, export.
 */
class MembershipApplicationController extends Controller implements HasMiddleware
{
    use AuthorizesPanelResource;

    public static function middleware(): array
    {
        return self::panelResourceMiddleware(
            'admin',
            'membership-applications',
            true,
            [
                'edit' => ['review'],
                'show' => ['cv'],
                'admin.membership-applications.export' => ['export'],
            ],
        );
    }

    public function index(Request $request): Response
    {
        $filters = $this->filters($request);

        $applications = $this->filteredQuery($filters)
            ->with('reviewer')
            ->latest()
            ->latest('id')
            ->paginate(15)
            ->withQueryString()
            ->through(fn (MembershipApplication $application) => $application->toAdminArray());

        return Inertia::render('Admin/MembershipApplications/Index', [
            'applications' => $applications,
            'stats' => [
                'total' => MembershipApplication::query()->count(),
                'pending' => MembershipApplication::query()->where('status', MembershipApplication::STATUS_PENDING)->count(),
                'accepted' => MembershipApplication::query()->where('status', MembershipApplication::STATUS_ACCEPTED)->count(),
                'rejected' => MembershipApplication::query()->where('status', MembershipApplication::STATUS_REJECTED)->count(),
            ],
            'filters' => $filters,
            'options' => $this->options(),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ]);
    }

    public function show(Request $request, MembershipApplication $membership_application): Response
    {
        $membership_application->loadMissing('reviewer');

        return Inertia::render('Admin/MembershipApplications/Show', [
            'application' => $membership_application->toAdminArray(),
            'options' => $this->options(),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ]);
    }

    /**
     * Accept, reject or reopen an application. Staff may also move it to another
     * category (an applicant often picks the wrong one), including honorary.
     */
    public function review(MembershipApplicationReviewRequest $request, MembershipApplication $membership_application): RedirectResponse
    {
        $status = $request->validated('status');
        $isPending = $status === MembershipApplication::STATUS_PENDING;

        $membership_application->update([
            'status' => $status,
            'category' => $request->validated('category') ?: $membership_application->category,
            'review_note' => filled($request->validated('review_note')) ? $request->validated('review_note') : null,
            'reviewed_by' => $isPending ? null : $request->user()->id,
            'reviewed_at' => $isPending ? null : now(),
        ]);

        $messages = [
            MembershipApplication::STATUS_ACCEPTED => 'تم قبول الطلب.',
            MembershipApplication::STATUS_REJECTED => 'تم رفض الطلب.',
            MembershipApplication::STATUS_PENDING => 'أُعيد الطلب إلى قيد المراجعة.',
        ];

        return back()->with('success', $messages[$status]);
    }

    public function destroy(MembershipApplication $membership_application): RedirectResponse
    {
        if ($membership_application->hasCv()) {
            Storage::disk(MembershipApplication::CV_DISK)->delete($membership_application->cv_path);
        }

        $membership_application->delete();

        return to_route('admin.membership-applications.index')->with('success', 'تم حذف الطلب.');
    }

    public function cv(MembershipApplication $membership_application): StreamedResponse
    {
        $disk = Storage::disk(MembershipApplication::CV_DISK);

        abort_unless($membership_application->hasCv() && $disk->exists($membership_application->cv_path), 404);

        $extension = pathinfo($membership_application->cv_path, PATHINFO_EXTENSION);

        return $disk->download(
            $membership_application->cv_path,
            'cv-'.$membership_application->id.'-'.str($membership_application->full_name)->slug()->limit(40, '').'.'.$extension,
        );
    }

    /**
     * The current list (same filters as the screen) as a UTF-8 CSV that Excel opens
     * directly; the byte-order mark keeps Arabic text readable there.
     */
    public function export(Request $request): StreamedResponse
    {
        $query = $this->filteredQuery($this->filters($request))->with('reviewer')->oldest('id');

        $columns = [
            'رقم الطلب' => fn (MembershipApplication $a) => $a->id,
            'تاريخ التقديم' => fn (MembershipApplication $a) => $a->created_at->format('Y-m-d H:i'),
            'الاسم الكامل' => fn (MembershipApplication $a) => $a->full_name,
            'البريد الإلكتروني' => fn (MembershipApplication $a) => $a->email,
            // The form only allows digits, spaces, + - ( ), so this cannot carry a harmful
            // formula; the invisible LTR mark keeps Excel from reading "+963…" as one.
            'رقم الهاتف' => fn (MembershipApplication $a) => "\u{200E}".$a->phone,
            'دولة الإقامة' => fn (MembershipApplication $a) => $a->country,
            'المدينة' => fn (MembershipApplication $a) => $a->city,
            'فئة العضوية' => fn (MembershipApplication $a) => $a->categoryLabel(),
            'المؤهل العلمي' => fn (MembershipApplication $a) => $a->qualification,
            'الاختصاص' => fn (MembershipApplication $a) => $a->specialization,
            'سنوات الخبرة' => fn (MembershipApplication $a) => $a->years_of_experience,
            'جهة العمل' => fn (MembershipApplication $a) => $a->employer,
            'سبب الانضمام' => fn (MembershipApplication $a) => $a->motivation,
            'سيرة ذاتية مرفقة' => fn (MembershipApplication $a) => $a->hasCv() ? 'نعم' : 'لا',
            'الحالة' => fn (MembershipApplication $a) => $a->statusLabel(),
            'ملاحظة المراجعة' => fn (MembershipApplication $a) => $a->review_note,
            'راجعه' => fn (MembershipApplication $a) => $a->reviewer?->name,
            'تاريخ المراجعة' => fn (MembershipApplication $a) => $a->reviewed_at?->format('Y-m-d H:i'),
            'لغة الطلب' => fn (MembershipApplication $a) => $a->locale,
        ];

        return response()->streamDownload(function () use ($query, $columns) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, array_keys($columns), escape: '');

            $query->chunk(500, function ($applications) use ($handle, $columns) {
                foreach ($applications as $application) {
                    fputcsv($handle, array_map(
                        fn (callable $value) => $this->safeCell($value($application)),
                        array_values($columns),
                    ), escape: '');
                }
            });

            fclose($handle);
        }, 'membership-applications-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array{query: string, status: string, category: string}
     */
    private function filters(Request $request): array
    {
        $status = $request->string('status')->toString();
        $category = $request->string('category')->toString();

        return [
            'query' => trim((string) $request->string('query')),
            'status' => in_array($status, MembershipApplication::STATUSES, true) ? $status : '',
            'category' => in_array($category, MembershipApplication::CATEGORIES, true) ? $category : '',
        ];
    }

    /**
     * @param  array{query: string, status: string, category: string}  $filters
     * @return Builder<MembershipApplication>
     */
    private function filteredQuery(array $filters): Builder
    {
        return MembershipApplication::query()
            ->search($filters['query'])
            ->when($filters['status'] !== '', fn (Builder $q) => $q->where('status', $filters['status']))
            ->when($filters['category'] !== '', fn (Builder $q) => $q->where('category', $filters['category']));
    }

    /**
     * @return array{statuses: array<int, array{value: string, label: string}>, categories: array<int, array{value: string, label: string}>}
     */
    private function options(): array
    {
        $pairs = fn (array $labels) => collect($labels)
            ->map(fn (string $label, string $value) => ['value' => $value, 'label' => $label])
            ->values()
            ->all();

        return [
            'statuses' => $pairs(MembershipApplication::STATUS_LABELS),
            'categories' => $pairs(MembershipApplication::CATEGORY_LABELS),
        ];
    }

    /**
     * Neutralises spreadsheet formula injection: a cell an applicant typed starting
     * with = + - or @ would otherwise run as a formula when staff open the file.
     */
    private function safeCell(mixed $value): string
    {
        $value = (string) ($value ?? '');

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'".$value : $value;
    }
}
