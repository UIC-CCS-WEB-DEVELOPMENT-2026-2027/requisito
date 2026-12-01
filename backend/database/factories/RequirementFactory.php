<?php

namespace Database\Factories;

use App\Models\Goal;
use App\Models\Requirement;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Requirement>
 */
class RequirementFactory extends Factory
{
    protected $model = Requirement::class;

    /**
     * Generate clearly labeled synthetic demonstration Requirements for testing.
     * Civic data rule: never assign verified status or fabricated verification dates.
     */
    public function definition(): array
    {
        $item = fake()->unique()->words(2, true);

        return [
            'goal_id' => Goal::factory(),
            'slug' => 'demo-req-' . Str::slug($item) . '-' . fake()->unique()->numberBetween(100, 999),
            'title' => '[Demo] ' . Str::title($item) . ' Item',
            'description' => 'Synthetic demonstration requirement generated for database testing only. Not official government guidance.',
            'notes' => 'Demonstration placeholder record; do not treat as official agency advice.',
            'guide_instructions' => 'Synthetic test instruction only; confirm real requirements with the relevant agency.',
            'requirement_type' => fake()->randomElement(['mandatory', 'conditional', 'recommended']),
            'copies' => fake()->optional(0.6)->numberBetween(1, 3),
            'validity_months' => fake()->optional(0.4)->randomElement([3, 6, 12]),
            'time_sensitive' => fake()->boolean(30),
            'source_url' => null,
            'application_url' => null,
            'verification_status' => 'unverified',
            'last_verified_at' => null,
            'revision' => fake()->numberBetween(1, 5),
            'condition_rules' => fake()->boolean(30) ? ['demoCondition' => 'yes'] : null,
            'is_demo' => true,
        ];
    }
}
