<?php

namespace Database\Factories;

use App\Models\WorkExperience;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

class WorkExperienceFactory extends Factory
{
    protected $model = WorkExperience::class;

    public function definition(): array
    {
        return [
            'resume_id' => Resume::factory(),
            'company' => $this->faker->company,
            'job_title' => $this->faker->jobTitle,
            'location' => $this->faker->city,
            'start_date' => $this->faker->date('Y-m'),
            'end_date' => $this->faker->date('Y-m'),
            'is_current' => false,
            'description' => $this->faker->paragraph,
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
