<?php

namespace Database\Factories;

use App\Models\Goal;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Goal>
 */
class GoalFactory extends Factory
{
    protected $model = Goal::class;

    /**
     * Generate clearly labeled synthetic demonstration Goals for testing.
     * Civic data rule: generated records are always unverified demo fixtures.
     */
    public function definition(): array
    {
        $topic = fake()->unique()->words(2, true);

        return [
            'slug' => 'demo-goal-' . Str::slug($topic) . '-' . fake()->unique()->numberBetween(100, 999),
            'title' => '[Demo] ' . Str::title($topic) . ' Track',
            'description' => 'Synthetic demonstration goal generated for relational testing only. Not official government guidance.',
            'category' => 'Demonstration testing',
            'audience' => 'Synthetic test fixture audience for Week 2 Laravel database verification.',
            'agency' => null,
            'verification_status' => 'unverified',
            'is_demo' => true,
            'is_sample' => true,
        ];
    }
}
