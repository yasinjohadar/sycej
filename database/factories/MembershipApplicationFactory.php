<?php

namespace Database\Factories;

use App\Models\MembershipApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MembershipApplication>
 */
class MembershipApplicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category' => MembershipApplication::CATEGORY_PROFESSIONAL,
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '+963 9'.fake()->numerify('## ### ###'),
            'country' => 'سوريا',
            'city' => 'دمشق',
            'qualification' => 'ماجستير',
            'specialization' => 'هندسة بيئية',
            'years_of_experience' => fake()->numberBetween(0, 20),
            'employer' => fake()->company(),
            'motivation' => 'أرغب في المساهمة بخبرتي في مشاريع المركز البيئية.',
            'cv_path' => null,
            'cv_original_name' => null,
            'locale' => 'ar',
            'status' => MembershipApplication::STATUS_PENDING,
            'review_note' => null,
            'reviewed_by' => null,
            'reviewed_at' => null,
            'consented_at' => now(),
        ];
    }

    public function category(string $category): static
    {
        return $this->state(fn () => ['category' => $category]);
    }

    public function accepted(): static
    {
        return $this->state(fn () => [
            'status' => MembershipApplication::STATUS_ACCEPTED,
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn () => [
            'status' => MembershipApplication::STATUS_REJECTED,
            'reviewed_by' => User::factory(),
            'reviewed_at' => now(),
        ]);
    }

    public function withCv(): static
    {
        return $this->state(fn () => [
            'cv_path' => MembershipApplication::CV_DIRECTORY.'/'.fake()->uuid().'.pdf',
            'cv_original_name' => 'cv.pdf',
        ]);
    }
}
