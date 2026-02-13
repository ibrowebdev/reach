<?php

namespace Database\Factories;

use App\Models\Education;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

class EducationFactory extends Factory
{
    protected $model = Education::class;

    public function definition(): array
    {
        return [
            'resume_id' => Resume::factory(),
            'institution' => $this->faker->company,
            'degree' => $this->faker->sentence(3),
            'field_of_study' => $this->faker->word,
            'location' => $this->faker->city,
            'start_date' => $this->faker->date('Y-m'),
            'end_date' => $this->faker->date('Y-m'),
            'gpa' => $this->faker->randomFloat(2, 2.0, 4.0),
            'description' => $this->faker->paragraph,
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
