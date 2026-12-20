<?php

namespace Database\Factories;

use App\Models\Initiative;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Initiative>
 */
class InitiativeFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title_ar' => 'مبادرة '.fake()->randomNumber(4),
            'title_en' => 'Initiative '.fake()->randomNumber(4),
            'location_ar' => 'حلب',
            'location_en' => 'Aleppo',
            'status' => Initiative::STATUS_IN_PROGRESS,
            'image_url' => null,
            'summary_ar' => 'ملخص قصير للمبادرة.',
            'summary_en' => 'A short summary of the initiative.',
            'description_ar' => 'وصف تفصيلي للمبادرة وأهدافها.',
            'description_en' => 'A detailed description of the initiative and its goals.',
            'is_published' => true,
            'sort_order' => 0,
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }

    public function hidden(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
