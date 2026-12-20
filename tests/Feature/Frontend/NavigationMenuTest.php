<?php

namespace Tests\Feature\Frontend;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * The header menu: eight entries, similar pages grouped under submenus, none removed.
 */
class NavigationMenuTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function localesProvider(): array
    {
        return ['ar' => ['ar'], 'en' => ['en']];
    }

    private function navigation(string $locale, string $page = 'home'): string
    {
        $content = $this->get(route('frontend.'.$page, ['locale' => $locale]))->assertOk()->getContent();
        preg_match('#<nav class="fe-nav".*?</nav>#s', $content, $match);

        return $match[0];
    }

    public function test_the_menu_has_the_eight_requested_entries_in_order(): void
    {
        $this->assertSame(
            ['home', 'about', 'areas', 'programs', 'knowledge', 'media_group', 'join', 'contact'],
            array_column(config('frontend.menu'), 'label'),
        );
    }

    #[DataProvider('localesProvider')]
    public function test_every_former_page_is_still_reachable_from_the_menu(string $locale): void
    {
        $nav = $this->navigation($locale);

        foreach (['home', 'about', 'areas', 'programs', 'knowledge', 'media', 'blog', 'team', 'partners', 'membership', 'governance', 'contact'] as $page) {
            $this->assertStringContainsString('href="'.route('frontend.'.$page, ['locale' => $locale]), $nav, "{$page} is missing from the menu.");
        }

        foreach (['about', 'media_group', 'join'] as $parent) {
            $this->assertStringContainsString('aria-controls="fe-submenu-'.$parent.'"', $nav);
        }
    }

    public function test_get_involved_links_straight_to_each_section(): void
    {
        $nav = $this->navigation('ar');
        $membership = route('frontend.membership', ['locale' => 'ar']);

        foreach (['membership', 'partnerships', 'support', 'volunteer'] as $section) {
            $this->assertStringContainsString('href="'.$membership.'#'.$section.'"', $nav);
        }
    }

    public function test_the_parent_lights_up_for_a_page_in_its_submenu(): void
    {
        $nav = $this->navigation('ar', 'governance');

        $this->assertMatchesRegularExpression('#<li class="fe-nav__item--parent is-active"\s+data-submenu\s*>\s*<a href="'.preg_quote(route('frontend.about', ['locale' => 'ar']), '#').'"#', $nav);
        $this->assertMatchesRegularExpression('#<a href="'.preg_quote(route('frontend.governance', ['locale' => 'ar']), '#').'"\s+aria-current="page"#', $nav);
    }

    public function test_the_blog_sits_under_media(): void
    {
        $nav = $this->navigation('en', 'blog');

        $this->assertMatchesRegularExpression('#<li class="fe-nav__item--parent is-active"\s+data-submenu\s*>\s*<a href="'.preg_quote(route('frontend.media', ['locale' => 'en']), '#').'"#', $nav);
    }
}
