<?php

namespace Tests\Feature\Admin;

use App\Models\Initiative;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class InitiativeAdminTest extends TestCase
{
    use RefreshDatabase;

    private const PERMISSIONS = [
        'admin.initiatives.list',
        'admin.initiatives.create',
        'admin.initiatives.edit',
        'admin.initiatives.delete',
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
            'title_ar' => 'مبادرة حماية التربة',
            'title_en' => '',
            'location_ar' => 'ريف حماة',
            'location_en' => '',
            'status' => 'in_progress',
            'image_url' => '/storage/media/soil.jpg',
            'summary_ar' => 'ملخص',
            'summary_en' => '',
            'description_ar' => 'تفاصيل',
            'description_en' => '',
            'is_published' => true,
            'sort_order' => 1,
            ...$overrides,
        ];
    }

    public function test_the_list_page_renders_with_counts(): void
    {
        Initiative::factory()->count(2)->create();
        Initiative::factory()->hidden()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.initiatives.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Admin/Initiatives/Index')
                ->has('initiatives.data', 3)
                ->where('stats.published', 2)
                ->where('stats.hidden', 1)
                ->has('statuses', 3));
    }

    public function test_an_initiative_can_be_created_updated_and_deleted(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.initiatives.store'), $this->payload())
            ->assertRedirect(route('admin.initiatives.index'));

        $initiative = Initiative::query()->sole();
        $this->assertSame('ريف حماة', $initiative->location_ar);
        $this->assertNull($initiative->title_en);

        $this->actingAs($admin)
            ->put(route('admin.initiatives.update', $initiative), $this->payload(['status' => 'completed']))
            ->assertRedirect(route('admin.initiatives.index'));

        $this->assertSame('completed', $initiative->refresh()->status);

        $this->actingAs($admin)->post(route('admin.initiatives.toggle-publish', $initiative));
        $this->assertFalse($initiative->refresh()->is_published);

        $this->actingAs($admin)->delete(route('admin.initiatives.destroy', $initiative));
        $this->assertModelMissing($initiative);
    }

    public function test_an_unknown_status_is_rejected(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.initiatives.store'), $this->payload(['status' => 'cancelled']))
            ->assertSessionHasErrors('status');
    }

    public function test_a_published_initiative_has_its_own_page_and_a_draft_does_not(): void
    {
        $published = Initiative::factory()->create(['title_en' => 'Soil protection', 'location_en' => 'Hama countryside', 'description_en' => 'Full details here.']);
        $draft = Initiative::factory()->hidden()->create();

        $this->get(route('frontend.programs.show', ['locale' => 'en', 'initiative' => $published->id]))
            ->assertOk()
            ->assertSee('Soil protection')
            ->assertSee('Hama countryside')
            ->assertSee('Full details here.');

        $this->get(route('frontend.programs.show', ['locale' => 'en', 'initiative' => $draft->id]))->assertNotFound();

        $this->get(route('frontend.programs', ['locale' => 'en']))
            ->assertOk()
            ->assertSee('Soil protection')
            ->assertSee('id="initiatives"', false);
    }

    public function test_staff_without_permission_are_kept_out(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.initiatives.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.initiatives.store'), $this->payload())->assertForbidden();
    }
}
