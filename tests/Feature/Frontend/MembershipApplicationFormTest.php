<?php

namespace Tests\Feature\Frontend;

use App\Models\MembershipApplication;
use App\Models\User;
use App\Notifications\Membership\MembershipApplicationReceived;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class MembershipApplicationFormTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'رنا الخطيب',
            'email' => 'rana@example.org',
            'phone' => '+963 944 123 456',
            'country' => 'سوريا',
            'city' => 'حلب',
            'category' => 'professional',
            'qualification' => 'ماجستير',
            'specialization' => 'هندسة بيئية',
            'years_of_experience' => 6,
            'employer' => 'جامعة حلب',
            'motivation' => 'أرغب في الإسهام في دراسات تلوث المياه وتوثيقها مع فريق المركز.',
            'terms' => '1',
        ], $overrides);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function localesProvider(): array
    {
        return ['ar' => ['ar'], 'en' => ['en']];
    }

    #[DataProvider('localesProvider')]
    public function test_the_form_page_shows_every_requested_field(string $locale): void
    {
        $response = $this->get(route('frontend.membership.apply', ['locale' => $locale]))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('action="'.route('frontend.membership.apply.store', ['locale' => $locale]).'"', false);

        foreach (['full_name', 'email', 'phone', 'country', 'city', 'qualification', 'specialization', 'years_of_experience', 'employer', 'motivation', 'cv', 'terms'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }

        foreach (MembershipApplication::APPLICABLE_CATEGORIES as $category) {
            $response->assertSee('name="category" value="'.$category.'"', false);
        }

        $response
            ->assertDontSee('value="honorary"', false)
            ->assertSee(trans('frontend.membership_apply.privacy.title', [], $locale));
    }

    public function test_the_category_can_be_preselected_from_the_link(): void
    {
        $this->get(route('frontend.membership.apply', ['locale' => 'ar', 'category' => 'student']))
            ->assertOk()
            ->assertSee('value="student" required checked', false);
    }

    public function test_a_valid_application_is_stored_with_its_cv_and_staff_are_notified(): void
    {
        Storage::fake(MembershipApplication::CV_DISK);
        Notification::fake();

        Permission::findOrCreate('admin.membership-applications.list', 'web');
        $reviewer = User::factory()->create()->givePermissionTo('admin.membership-applications.list');
        $admin = User::factory()->create()->assignRole(Role::findOrCreate('admin', 'web'));
        $unrelated = User::factory()->create();

        $this->post(route('frontend.membership.apply.store', ['locale' => 'en']), $this->payload([
            'cv' => UploadedFile::fake()->create('my-cv.pdf', 300, 'application/pdf'),
        ]))
            ->assertRedirect(route('frontend.membership.apply', ['locale' => 'en']))
            ->assertSessionHas('membership_applied', true);

        $application = MembershipApplication::query()->sole();

        $this->assertSame('rana@example.org', $application->email);
        $this->assertSame('professional', $application->category);
        $this->assertSame(6, $application->years_of_experience);
        $this->assertSame('en', $application->locale);
        $this->assertSame(MembershipApplication::STATUS_PENDING, $application->status);
        $this->assertSame('my-cv.pdf', $application->cv_original_name);
        $this->assertNotNull($application->consented_at);
        Storage::disk(MembershipApplication::CV_DISK)->assertExists($application->cv_path);
        $this->assertStringStartsWith(MembershipApplication::CV_DIRECTORY.'/', $application->cv_path);

        Notification::assertSentTo([$reviewer, $admin], MembershipApplicationReceived::class);
        Notification::assertNotSentTo($unrelated, MembershipApplicationReceived::class);
    }

    public function test_the_success_message_replaces_the_form(): void
    {
        $this->withSession(['membership_applied' => true])
            ->get(route('frontend.membership.apply', ['locale' => 'ar']))
            ->assertOk()
            ->assertSee(trans('frontend.membership_apply.sent_title', [], 'ar'))
            ->assertDontSee('name="full_name"', false);
    }

    public function test_the_cv_and_employer_are_optional(): void
    {
        Notification::fake();

        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), $this->payload(['employer' => '']))
            ->assertSessionHasNoErrors();

        $application = MembershipApplication::query()->sole();
        $this->assertNull($application->employer);
        $this->assertNull($application->cv_path);
    }

    public function test_required_fields_and_consent_are_enforced(): void
    {
        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), [])
            ->assertSessionHasErrors([
                'full_name', 'email', 'phone', 'country', 'city', 'category',
                'qualification', 'specialization', 'years_of_experience', 'motivation', 'terms',
            ]);

        $this->assertDatabaseCount('membership_applications', 0);
    }

    public function test_honorary_membership_cannot_be_applied_for(): void
    {
        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), $this->payload(['category' => 'honorary']))
            ->assertSessionHasErrors('category');

        $this->assertDatabaseCount('membership_applications', 0);
    }

    public function test_a_cv_must_be_a_document_within_the_size_limit(): void
    {
        Storage::fake(MembershipApplication::CV_DISK);

        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), $this->payload([
            'cv' => UploadedFile::fake()->create('payload.exe', 10, 'application/octet-stream'),
        ]))->assertSessionHasErrors('cv');

        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), $this->payload([
            'cv' => UploadedFile::fake()->create('huge.pdf', 6000, 'application/pdf'),
        ]))->assertSessionHasErrors('cv');

        $this->assertDatabaseCount('membership_applications', 0);
    }

    public function test_an_invalid_phone_number_is_rejected(): void
    {
        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), $this->payload(['phone' => '=HYPERLINK("x")']))
            ->assertSessionHasErrors('phone');
    }

    public function test_a_bot_filling_the_honeypot_is_told_it_succeeded_but_nothing_is_stored(): void
    {
        Notification::fake();

        $this->post(route('frontend.membership.apply.store', ['locale' => 'ar']), $this->payload(['website' => 'spam.example']))
            ->assertSessionHas('membership_applied', true);

        $this->assertDatabaseCount('membership_applications', 0);
        Notification::assertNothingSent();
    }
}
