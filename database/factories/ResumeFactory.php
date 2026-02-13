<?php

namespace Database\Factories;

use App\Models\Resume;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResumeFactory extends Factory
{
    protected $model = Resume::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->jobTitle,
            'full_name' => $this->faker->name,
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'location' => $this->faker->city . ', ' . $this->faker->stateAbbr,
            'linkedin' => $this->faker->url,
            'website' => $this->faker->url,
            'github' => $this->faker->url,
            'professional_summary' => $this->faker->paragraph,
            'template' => 'classic',
            'is_published' => $this->faker->boolean,
        ];
    }
}
