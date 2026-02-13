<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

class SkillFactory extends Factory
{
    protected $model = Skill::class;

    public function definition(): array
    {
        return [
            'resume_id' => Resume::factory(),
            'name' => $this->faker->word,
            'proficiency' => $this->faker->randomElement(['beginner', 'intermediate', 'advanced', 'expert']),
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
