<?php

namespace Database\Factories;

use App\Models\Publication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Publication>
 */
class PublicationFactory extends Factory
{
    protected $model = Publication::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(6),
            'abstract' => fake()->paragraph(),
            'content' => fake()->paragraphs(3, true),
            'authors' => fake()->name().', '.fake()->name(),
            'keywords' => implode(', ', fake()->words(4)),
            'publication_type' => 'jurnal',
            'status' => Publication::STATUS_DRAFT,
            'views' => 0,
            'downloads' => 0,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => Publication::STATUS_PUBLISHED]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => Publication::STATUS_DRAFT]);
    }
}
