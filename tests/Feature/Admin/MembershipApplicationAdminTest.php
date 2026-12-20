<?php

namespace Tests\Feature\Admin;

use App\Models\MembershipApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MembershipApplicationAdminTest extends TestCase
{
    use RefreshDatabase;

    private const PERMISSIONS = [
        'admin.membership-applications.list',
        'admin.membership-applications.show',
        'admin.membership-applications.edit',
        'admin.membership-applications.delete',
        'admin.membership-applications.export',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        foreach (self::PERMISSIONS as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findOrCreate('admin', 'web')->syncPermissions(Permission::all());
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole('admin');
    }

    public function test_the_list_page_renders_with_counts(): void
    {
        MembershipApplication::factory()->count(2)->create();
        MembershipApplication::factory()->accepted()->create();
        MembershipApplication::factory()->rejected()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.membership-applications.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/MembershipApplications/Index')
                ->has('applications.data', 4)
                ->where('stats.total', 4)
                ->where('stats.pending', 2)
                ->where('stats.accepted', 1)
                ->where('stats.rejected', 1)
                ->has('options.categories', 4)
                ->has('options.statuses', 3));
    }

    public function test_the_list_can_be_filtered_by_status_category_and_search(): void
    {
        MembershipApplication::factory()->create(['full_name' => 'Rana Pending']);
        MembershipApplication::factory()->accepted()->category('student')->create(['full_name' => 'Omar Student']);
        MembershipApplication::factory()->accepted()->create(['full_name' => 'Lina Professional']);

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.membership-applications.index', ['status' => 'accepted', 'category' => 'student']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('applications.data', 1)
                ->where('applications.data.0.full_name', 'Omar Student')
                ->where('filters.status', 'accepted')
                ->where('filters.category', 'student'));

        $this->actingAs($admin)
            ->get(route('admin.membership-applications.index', ['query' => 'Lina']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('applications.data', 1)
                ->where('applications.data.0.full_name', 'Lina Professional'));

        $this->actingAs($admin)
            ->get(route('admin.membership-applications.index', ['status' => 'bogus']))
            ->assertInertia(fn (Assert $page) => $page
                ->has('applications.data', 3)
                ->where('filters.status', ''));
    }

    public function test_the_detail_page_shows_the_application(): void
    {
        $application = MembershipApplication::factory()->withCv()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.membership-applications.show', $application))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/MembershipApplications/Show')
                ->where('application.id', $application->id)
                ->where('application.email', $application->email)
                ->where('application.has_cv', true)
                ->where('application.status', 'pending'));
    }

    public function test_an_application_can_be_accepted_with_a_note_and_a_new_category(): void
    {
        $admin = $this->admin();
        $application = MembershipApplication::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.membership-applications.review', $application), [
                'status' => 'accepted',
                'category' => 'associate',
                'review_note' => 'Meets the associate requirements.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $application->refresh();
        $this->assertSame(MembershipApplication::STATUS_ACCEPTED, $application->status);
        $this->assertSame('associate', $application->category);
        $this->assertSame('Meets the associate requirements.', $application->review_note);
        $this->assertSame($admin->id, $application->reviewed_by);
        $this->assertNotNull($application->reviewed_at);
    }

    public function test_an_application_can_be_rejected_and_reopened(): void
    {
        $admin = $this->admin();
        $application = MembershipApplication::factory()->create();

        $this->actingAs($admin)
            ->post(route('admin.membership-applications.review', $application), ['status' => 'rejected'])
            ->assertSessionHasNoErrors();

        $this->assertSame(MembershipApplication::STATUS_REJECTED, $application->refresh()->status);

        $this->actingAs($admin)
            ->post(route('admin.membership-applications.review', $application), ['status' => 'pending'])
            ->assertSessionHasNoErrors();

        $application->refresh();
        $this->assertSame(MembershipApplication::STATUS_PENDING, $application->status);
        $this->assertNull($application->reviewed_by);
        $this->assertNull($application->reviewed_at);
    }

    public function test_an_unknown_status_is_rejected(): void
    {
        $application = MembershipApplication::factory()->create();

        $this->actingAs($this->admin())
            ->post(route('admin.membership-applications.review', $application), ['status' => 'approved'])
            ->assertSessionHasErrors('status');

        $this->assertSame(MembershipApplication::STATUS_PENDING, $application->refresh()->status);
    }

    public function test_the_cv_can_be_downloaded(): void
    {
        Storage::fake(MembershipApplication::CV_DISK);
        $application = MembershipApplication::factory()->withCv()->create(['full_name' => 'Rana Khatib']);
        Storage::disk(MembershipApplication::CV_DISK)->put($application->cv_path, 'pdf-bytes');

        $response = $this->actingAs($this->admin())
            ->get(route('admin.membership-applications.cv', $application))
            ->assertOk()
            ->assertDownload('cv-'.$application->id.'-rana-khatib.pdf');

        $this->assertSame('pdf-bytes', $response->streamedContent());
    }

    public function test_a_missing_cv_returns_not_found(): void
    {
        Storage::fake(MembershipApplication::CV_DISK);
        $application = MembershipApplication::factory()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.membership-applications.cv', $application))
            ->assertNotFound();
    }

    public function test_deleting_an_application_removes_its_cv(): void
    {
        Storage::fake(MembershipApplication::CV_DISK);
        $application = MembershipApplication::factory()->withCv()->create();
        Storage::disk(MembershipApplication::CV_DISK)->put($application->cv_path, 'pdf-bytes');

        $this->actingAs($this->admin())
            ->delete(route('admin.membership-applications.destroy', $application))
            ->assertRedirect(route('admin.membership-applications.index'));

        $this->assertModelMissing($application);
        Storage::disk(MembershipApplication::CV_DISK)->assertMissing($application->cv_path);
    }

    public function test_the_export_is_an_excel_friendly_csv_that_respects_the_filters(): void
    {
        MembershipApplication::factory()->accepted()->create(['full_name' => 'Accepted Person', 'phone' => '+963 911 111 111']);
        MembershipApplication::factory()->create(['full_name' => 'Pending Person']);
        MembershipApplication::factory()->accepted()->create(['full_name' => 'Formula Person', 'employer' => '=cmd|calc']);

        $response = $this->actingAs($this->admin())
            ->get(route('admin.membership-applications.export', ['status' => 'accepted']))
            ->assertOk()
            ->assertDownload('membership-applications-'.now()->format('Y-m-d').'.csv');

        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));

        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv, 'The BOM makes Excel read the file as UTF-8.');
        $this->assertStringContainsString('الاسم الكامل', $csv);
        $this->assertStringContainsString('Accepted Person', $csv);
        $this->assertStringContainsString('مقبول', $csv);
        $this->assertStringNotContainsString('Pending Person', $csv);
        $this->assertStringContainsString("'=cmd|calc", $csv, 'Formula-looking cells are neutralised.');
        $this->assertStringContainsString("\u{200E}+963 911 111 111", $csv);
    }

    public function test_staff_without_permissions_are_kept_out(): void
    {
        $application = MembershipApplication::factory()->create();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.membership-applications.index'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.membership-applications.show', $application))->assertForbidden();
        $this->actingAs($user)->get(route('admin.membership-applications.export'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.membership-applications.review', $application), ['status' => 'accepted'])->assertForbidden();
        $this->actingAs($user)->delete(route('admin.membership-applications.destroy', $application))->assertForbidden();
    }

    public function test_a_viewer_cannot_review_delete_or_export(): void
    {
        $application = MembershipApplication::factory()->create();
        $viewer = User::factory()->create()->givePermissionTo([
            'admin.membership-applications.list',
            'admin.membership-applications.show',
        ]);

        $this->actingAs($viewer)->get(route('admin.membership-applications.index'))->assertOk();
        $this->actingAs($viewer)->get(route('admin.membership-applications.show', $application))->assertOk();
        $this->actingAs($viewer)->get(route('admin.membership-applications.export'))->assertForbidden();
        $this->actingAs($viewer)->post(route('admin.membership-applications.review', $application), ['status' => 'accepted'])->assertForbidden();
        $this->actingAs($viewer)->delete(route('admin.membership-applications.destroy', $application))->assertForbidden();

        $this->assertSame(MembershipApplication::STATUS_PENDING, $application->refresh()->status);
    }
}
