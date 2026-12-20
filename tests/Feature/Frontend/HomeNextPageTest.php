<?php

namespace Tests\Feature\Frontend;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Models\Initiative;
use App\Models\MediaAppearance;
use App\Models\Publication;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The redesigned home page (/home-next), section by section as the review asked.
 */
class HomeNextPageTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function localesProvider(): array
    {
        return ['ar' => ['ar'], 'en' => ['en']];
    }

    private function page(string $locale = 'ar'): string
    {
        return $this->get(route('frontend.home_next', ['locale' => $locale]))->assertOk()->getContent();
    }

    #[DataProvider('localesProvider')]
    public function test_the_hero_keeps_about_and_swaps_areas_for_get_involved(string $locale): void
    {
        $content = $this->page($locale);

        $this->assertStringContainsString(e(trans('frontend.home_next.hero.about', [], $locale)), $content);
        $this->assertStringContainsString('href="#home-join"', $content);
        $this->assertStringContainsString(e(trans('frontend.home_next.hero.join', [], $locale)), $content);
        $this->assertStringNotContainsString('href="#home-areas"', $content);
        $this->assertStringContainsString('id="home-join"', $content);
    }

    #[DataProvider('localesProvider')]
    public function test_the_six_fields_sit_in_three_main_area_cards_linking_to_their_sections(string $locale): void
    {
        $content = $this->page($locale);
        $groups = trans('frontend.home_next.areas.groups', [], $locale);

        $this->assertCount(3, $groups);
        $this->assertSame(7, array_sum(array_map(fn (array $group) => count($group['items']), $groups)));
        $this->assertSame(['justice', 'research', 'awareness'], array_column($groups, 'key'));

        foreach ($groups as $group) {
            $this->assertStringContainsString(e($group['title']), $content);
            $this->assertStringContainsString('href="'.route('frontend.areas', ['locale' => $locale]).'#'.$group['key'].'"', $content);

            foreach ($group['items'] as $item) {
                $this->assertStringContainsString(e($item['title']), $content);
            }
        }

        // Each key is a real section of the areas page.
        $areas = $this->get(route('frontend.areas', ['locale' => $locale]))->getContent();
        foreach ($groups as $group) {
            $this->assertStringContainsString('id="'.$group['key'].'"', $areas);
        }
    }

    public function test_issue_cards_show_their_picture_and_link_to_their_articles(): void
    {
        $category = BlogCategory::factory()->create(['slug' => 'water-issues', 'is_active' => true]);

        SiteSetting::current()->update(['home_issues' => [
            'water' => ['image_url' => '/storage/media/water.jpg', 'blog_category_id' => $category->id],
        ]]);

        $content = $this->page('ar');

        $this->assertSame(4, substr_count($content, 'class="fe-hn-issue '));
        $this->assertStringContainsString('src="/storage/media/water.jpg"', $content);
        $this->assertStringContainsString('href="'.route('frontend.blog.category', ['locale' => 'ar', 'slug' => 'water-issues']).'"', $content);
        // Unlinked cards fall back to the areas of work.
        $this->assertSame(3, substr_count($content, 'class="fe-hn-issue__more" href="'.route('frontend.areas', ['locale' => 'ar']).'#research"'));
    }

    public function test_the_publications_area_is_hidden_without_published_publications(): void
    {
        Publication::factory()->hidden()->create();
        Publication::factory()->create(['published_on' => now()->addWeek()]);

        $content = $this->page();

        $this->assertStringNotContainsString('id="home-publications"', $content);
        foreach (trans('frontend.home_next.knowledge.items', [], 'ar') as $item) {
            $this->assertStringContainsString(e($item['title']), $content);
        }
    }

    public function test_the_three_newest_publications_are_shown_with_their_details(): void
    {
        Publication::factory()->create(['title_ar' => 'أقدم إصدار', 'published_on' => '2025-01-01']);
        Publication::factory()->type(Publication::TYPE_POSITION_PAPER)->create([
            'title_ar' => 'ورقة موقف المياه',
            'title_en' => 'Water position paper',
            'cover_url' => '/storage/media/cover.jpg',
            'url' => 'https://sycej.org/files/water.pdf',
            'published_on' => '2026-06-10',
        ]);
        Publication::factory()->count(2)->create(['published_on' => '2026-05-01']);

        $content = $this->page('en');

        $this->assertStringContainsString('id="home-publications"', $content);
        $this->assertSame(3, substr_count($content, 'class="fe-pub"'));
        $this->assertStringNotContainsString('أقدم إصدار', $content);
        $this->assertStringContainsString('Water position paper', $content);
        $this->assertStringContainsString(trans('frontend.home_next.knowledge.types.position_paper', [], 'en'), $content);
        $this->assertStringContainsString('datetime="2026-06-10"', $content);
        $this->assertStringContainsString('src="/storage/media/cover.jpg"', $content);
        $this->assertStringContainsString('href="https://sycej.org/files/water.pdf"', $content);
    }

    public function test_only_approved_initiatives_are_shown_three_at_most(): void
    {
        Initiative::factory()->hidden()->create(['title_ar' => 'مبادرة غير معتمدة']);
        $shown = Initiative::factory()->status(Initiative::STATUS_COMPLETED)->create([
            'title_ar' => 'مبادرة تدوير النفايات',
            'location_ar' => 'ريف دمشق',
            'image_url' => '/storage/media/init.jpg',
            'sort_order' => 0,
        ]);
        Initiative::factory()->count(3)->create(['sort_order' => 5]);

        $content = $this->page('ar');

        $this->assertSame(3, substr_count($content, 'class="fe-init"'));
        $this->assertStringNotContainsString('مبادرة غير معتمدة', $content);
        $this->assertStringContainsString('مبادرة تدوير النفايات', $content);
        $this->assertStringContainsString('ريف دمشق', $content);
        $this->assertStringContainsString('src="/storage/media/init.jpg"', $content);
        $this->assertStringContainsString(trans('frontend.home_next.programs.statuses.completed', [], 'ar'), $content);
        $this->assertStringContainsString('href="'.route('frontend.programs.show', ['locale' => 'ar', 'initiative' => $shown->id]).'"', $content);
    }

    public function test_no_initiative_cards_render_when_none_are_approved(): void
    {
        Initiative::factory()->hidden()->count(2)->create();

        $content = $this->page();

        $this->assertStringNotContainsString('class="fe-init"', $content);
        $this->assertStringContainsString(e(trans('frontend.home_next.programs.lead', [], 'ar')), $content);
    }

    public function test_founder_interviews_are_kept_apart_from_center_news(): void
    {
        foreach (['2026-01-01', '2026-03-01', '2026-02-01', '2025-01-01'] as $date) {
            MediaAppearance::factory()->video()->create(['published_on' => $date, 'title' => 'لقاء '.$date]);
        }
        MediaAppearance::factory()->create(['kind' => 'article', 'title' => 'تصريح صحفي']);
        BlogPost::factory()->published()->count(4)->create(['language' => 'ar']);
        BlogPost::factory()->published()->create(['language' => 'en', 'title' => 'An English only post']);

        $content = $this->page('ar');

        $founder = strpos($content, 'class="fe-hn-founder"');
        $center = strpos($content, 'class="fe-hn-center"');
        $this->assertNotFalse($founder);
        $this->assertNotFalse($center);

        $founderBlock = substr($content, $founder, $center - $founder);
        $this->assertSame(3, substr_count($founderBlock, 'data-kind="video"'));
        $this->assertStringNotContainsString('لقاء 2025-01-01', $founderBlock, 'Only the three newest videos.');
        $this->assertStringNotContainsString('تصريح صحفي', $content);

        $centerBlock = substr($content, $center);
        $this->assertSame(3, substr_count($centerBlock, 'class="fe-post fe-post--grid'));
        $this->assertStringNotContainsString('An English only post', $content);
    }

    public function test_video_titles_follow_the_page_language(): void
    {
        MediaAppearance::factory()->video()->create([
            'title' => 'لقاء على قناة سوريا',
            'title_language' => 'ar',
            'title_translation' => 'Interview on Syria TV',
        ]);

        $this->assertStringContainsString('Interview on Syria TV', $this->page('en'));
        $this->assertStringNotContainsString('لقاء على قناة سوريا', $this->page('en'));
        $this->assertStringContainsString('لقاء على قناة سوريا', $this->page('ar'));
    }

    public function test_media_blocks_are_hidden_when_empty(): void
    {
        $content = $this->page();

        $this->assertStringNotContainsString('class="fe-hn-founder"', $content);
        $this->assertStringNotContainsString('class="fe-hn-center"', $content);
    }

    #[DataProvider('localesProvider')]
    public function test_each_get_involved_card_has_a_button_to_its_own_section(string $locale): void
    {
        $content = $this->page($locale);
        $membership = route('frontend.membership', ['locale' => $locale]);
        $paths = trans('frontend.home_next.join.items', [], $locale);

        $this->assertSame(['membership', 'partnerships', 'support'], array_column($paths, 'key'));

        foreach ($paths as $path) {
            $this->assertStringContainsString('class="fe-btn fe-btn--mint fe-hn-joincard__btn" href="'.$membership.'#'.$path['key'].'"', $content);
        }

        $target = $this->get($membership)->getContent();
        foreach ($paths as $path) {
            $this->assertStringContainsString('id="'.$path['key'].'"', $target);
        }
    }
}
