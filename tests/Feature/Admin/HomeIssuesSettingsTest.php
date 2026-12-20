<?php

namespace Tests\Feature\Admin;

use App\Models\BlogCategory;
use App\Models\MediaAppearance;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

/**
 * The admin side of the home page review: issue card pictures and links, and video title translations.
 */
class HomeIssuesSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin.site-settings.list', 'admin.site-settings.edit', 'admin.media-appearances.list', 'admin.media-appearances.create', 'admin.media-appearances.edit', 'admin.media-appearances.delete'] as $permission) {
            Permission::findOrCreate($permission, 'web');
        }

        Role::findOrCreate('admin', 'web')->syncPermissions(Permission::all());
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole('admin');
    }

    public function test_the_settings_screen_lists_the_four_issue_cards(): void
    {
        BlogCategory::factory()->create(['name' => 'المياه']);

        $this->actingAs($this->admin())
            ->get(route('admin.site-settings.edit'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->has('issueOptions', 4)
                ->where('issueOptions.0.key', 'waste')
                ->has('homeIssues.water')
                ->has('blogCategories', 1));
    }

    public function test_issue_pictures_and_categories_are_saved(): void
    {
        $category = BlogCategory::factory()->create();

        $this->actingAs($this->admin())
            ->put(route('admin.site-settings.home-issues'), ['issues' => [
                'water' => ['image_url' => '/storage/media/water.jpg', 'blog_category_id' => $category->id],
                'climate' => ['image_url' => '', 'blog_category_id' => ''],
            ]])
            ->assertRedirect(route('admin.site-settings.edit'));

        $issues = SiteSetting::current()->homeIssues();
        $this->assertSame('/storage/media/water.jpg', $issues['water']['image_url']);
        $this->assertSame($category->id, $issues['water']['blog_category_id']);
        $this->assertNull($issues['climate']['image_url']);
        $this->assertNull($issues['waste']['blog_category_id']);
    }

    public function test_invalid_issue_values_are_rejected(): void
    {
        $this->actingAs($this->admin())
            ->put(route('admin.site-settings.home-issues'), ['issues' => [
                'water' => ['image_url' => 'javascript:alert(1)', 'blog_category_id' => 999],
            ]])
            ->assertSessionHasErrors(['issues.water.image_url', 'issues.water.blog_category_id']);
    }

    public function test_a_viewer_cannot_change_the_issue_cards(): void
    {
        $viewer = User::factory()->create()->givePermissionTo('admin.site-settings.list');

        $this->actingAs($viewer)
            ->put(route('admin.site-settings.home-issues'), ['issues' => ['water' => ['image_url' => '/x.jpg']]])
            ->assertForbidden();
    }

    public function test_a_video_title_translation_is_saved(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.media-appearances.store'), [
                'kind' => 'video',
                'title' => 'لقاء على قناة سوريا',
                'title_language' => 'ar',
                'title_translation' => 'Interview on Syria TV',
                'channel_ar' => 'تلفزيون سوريا',
                'channel_en' => '',
                'url' => 'https://www.youtube.com/watch?v=t04dnchKgyE',
                'image_url' => '',
                'published_on' => '2026-10-01',
                'is_published' => true,
                'is_featured' => false,
                'sort_order' => 0,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('Interview on Syria TV', MediaAppearance::query()->sole()->title_translation);
    }
}
