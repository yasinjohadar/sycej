<?php

namespace App\Notifications\Membership;

use App\Enums\NotificationCategory;
use App\Models\MembershipApplication;
use App\Notifications\BaseNotification;

class MembershipApplicationReceived extends BaseNotification
{
    public function __construct(public MembershipApplication $application)
    {
        parent::__construct();
    }

    public function category(): NotificationCategory
    {
        return NotificationCategory::Membership;
    }

    public function title(object $notifiable): string
    {
        return 'طلب عضوية جديد';
    }

    public function message(object $notifiable): string
    {
        return "وصل طلب {$this->application->categoryLabel()} من {$this->application->full_name} ({$this->application->email}).";
    }

    public function actionUrl(object $notifiable): ?string
    {
        return route('admin.membership-applications.show', $this->application->id);
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(object $notifiable): array
    {
        return ['membership_application_id' => $this->application->id];
    }
}
