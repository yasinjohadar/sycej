<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Initiative;
use App\Models\Publication;
use App\Support\FrontendSite;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('frontend.pages.home', [
            'mediaItems' => FrontendSite::homeMedia(),
            'latestPosts' => BlogPost::query()
                ->published()
                ->where('language', app()->getLocale())
                ->with('category')
                ->latest('published_at')
                ->latest('id')
                ->limit(4)
                ->get(),
        ]);
    }

    /**
     * The redesigned home page, previewed at /{locale}/home-next until it is approved.
     */
    public function homeNext(): View
    {
        return view('frontend.pages.home-next', [
            'issueLinks' => FrontendSite::homeIssues(),
            'publications' => Publication::query()->published()->latestFirst()->limit(3)->get(),
            'initiatives' => Initiative::query()->published()->ordered()->limit(3)->get(),
            'videos' => FrontendSite::latestVideos(3),
            'latestPosts' => BlogPost::query()
                ->published()
                ->where('language', app()->getLocale())
                ->with('category')
                ->latest('published_at')
                ->latest('id')
                ->limit(3)
                ->get(),
        ]);
    }

    public function about(): View
    {
        return view('frontend.pages.about');
    }

    public function areas(): View
    {
        return view('frontend.pages.areas');
    }

    public function programs(): View
    {
        return view('frontend.pages.programs', [
            'initiatives' => Initiative::query()->published()->ordered()->get(),
        ]);
    }

    /**
     * One approved initiative. Unpublished ones are not found, so a draft never leaks.
     */
    public function initiative(Initiative $initiative): View
    {
        abort_unless($initiative->is_published, 404);

        return view('frontend.pages.initiative', [
            'initiative' => $initiative,
            'others' => Initiative::query()->published()->whereKeyNot($initiative->id)->ordered()->limit(3)->get(),
        ]);
    }

    public function knowledge(): View
    {
        return view('frontend.pages.knowledge');
    }

    public function media(): View
    {
        return view('frontend.pages.media', [
            'items' => FrontendSite::media(),
        ]);
    }

    public function team(): View
    {
        return view('frontend.pages.team', [
            'team' => FrontendSite::team(),
            'videos' => FrontendSite::media('video'),
        ]);
    }

    public function partners(): View
    {
        return view('frontend.pages.partners');
    }

    public function governance(): View
    {
        return view('frontend.pages.governance');
    }

    public function membership(): View
    {
        return view('frontend.pages.membership');
    }
}
