<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\MembershipApplicationRequest;
use App\Models\MembershipApplication;
use App\Notifications\Membership\MembershipApplicationReceived;
use App\Support\NotificationRecipients;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

/**
 * The public membership application form; submissions land in the admin panel for review.
 */
class MembershipApplicationController extends Controller
{
    public function create(Request $request): View
    {
        $requested = $request->query('category');

        return view('frontend.pages.membership-apply', [
            'categories' => MembershipApplication::APPLICABLE_CATEGORIES,
            'selectedCategory' => old('category', in_array($requested, MembershipApplication::APPLICABLE_CATEGORIES, true) ? $requested : null),
        ]);
    }

    public function store(MembershipApplicationRequest $request): RedirectResponse
    {
        /*
         * A bot that filled the honeypot gets the same success message as a person,
         * so it learns nothing about why its application went nowhere.
         */
        if (! $request->isFromBot()) {
            $data = $request->safe()->except(['cv', 'terms', MembershipApplicationRequest::HONEYPOT]);
            $cv = $request->file('cv');

            $application = MembershipApplication::query()->create([
                ...$data,
                'employer' => filled($data['employer'] ?? null) ? $data['employer'] : null,
                'cv_path' => $cv?->store(MembershipApplication::CV_DIRECTORY, MembershipApplication::CV_DISK),
                'cv_original_name' => $cv ? mb_substr($cv->getClientOriginalName(), 0, 255) : null,
                'locale' => app()->getLocale(),
                'status' => MembershipApplication::STATUS_PENDING,
                'consented_at' => now(),
            ]);

            Notification::send(
                NotificationRecipients::forPermission('admin.membership-applications.list'),
                new MembershipApplicationReceived($application)
            );
        }

        return to_route('frontend.membership.apply')->with('membership_applied', true);
    }
}
