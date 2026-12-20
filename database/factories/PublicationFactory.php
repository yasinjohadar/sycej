<?php

namespace Database\Factories;

use App\Models\Publication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Publication>
 */
class PublicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => Publication::TYPE_STUDY,
            'title_ar' => 'دراسة '.fake()->randomNumber(4),
            'title_en' => 'Study '.fake()->randomNumber(4),
            'cover_url' => null,
            'url' => 'https://sycej.org/files/'.fake()->uuid().'.pdf',
            'published_on' => fake()->dateTimeBetween('-1 year', '-1 day')->format('Y-m-d'),
            'is_published' => true,
        ];
    }

    public function type(string $type): static
    {
        return $this->state(fn () => ['type' => $type]);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
