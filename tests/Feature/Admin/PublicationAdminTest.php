<?php

namespace Tests\Feature\Admin;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PublicationAdminTest extends TestCase
{
    use RefreshDatabase;

    private const PERMISSIONS = [
        'admin.publications.list',
        'admin.publications.create',
        'admin.publications.edit',
        'admin.publications.delete',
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

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return [
            'type' => 'study',
            'title_ar' => 'تقرير تلوث نهر بردى',
            'title_en' => '',
            'cover_url' => '/storage/media/barada.jpg',
            'url' => 'https://sycej.org/files/barada.pdf',
            'published_on' => '2026-11-01',
            'is_published' => true,
            ...$overrides,
        ];
    }

    public function test_the_list_page_renders_with_counts_and_filters(): void
    {
        Publication::factory()->count(2)->create();
        Publication::factory()->type(Publication::TYPE_MAP)->hidden()->create();

        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.publications.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Publications/Index')
                ->has('publications.data', 3)
                ->where('stats.total', 3)
                ->where('stats.hidden', 1)
                ->has('types', 4));

        $this->actingAs($admin)
            ->get(route('admin.publications.index', ['type' => 'map']))
            ->assertInertia(fn (Assert $page) => $page->has('publications.data', 1));
    }

    public function test_a_publication_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.publications.store'), $this->payload())
            ->assertRedirect(route('admin.publications.index'));

        $publication = Publication::query()->sole();
        $this->assertSame('تقرير تلوث نهر بردى', $publication->title_ar);
        $this->assertNull($publication->title_en);
        $this->assertSame('2026-11-01', $publication->published_on->toDateString());

        $this->actingAs($admin)
            ->put(route('admin.publications.update', $publication), $this->payload(['title_en' => 'Barada report', 'type' => 'legislation']))
            ->assertRedirect(route('admin.publications.index'));

        $publication->refresh();
        $this->assertSame('Barada report', $publication->title_en);
        $this->assertSame('legislation', $publication->type);

        $this->actingAs($admin)->post(route('admin.publications.toggle-publish', $publication));
        $this->assertFalse($publication->refresh()->is_published);

        $this->actingAs($admin)->delete(route('admin.publications.destroy', $publication));
        $this->assertModelMissing($publication);
    }

    public function test_invalid_input_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.publications.store'), $this->payload(['type' => 'novel', 'url' => 'javascript:alert(1)', 'title_ar' => '']))
            ->assertSessionHasErrors(['type', 'url', 'title_ar']);

        $this->assertDatabaseCount('publications', 0);
    }

    public function test_staff_without_permission_are_kept_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.publications.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.publications.store'), $this->payload())->assertForbidden();
    }
}
