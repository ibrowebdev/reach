<?php

namespace Database\Factories;

use App\Models\CoverLetter;
use App\Models\User;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

class CoverLetterFactory extends Factory
{
    protected $model = CoverLetter::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'resume_id' => Resume::factory(),
            'title' => $this->faker->sentence(3),
            'company_name' => $this->faker->company,
            'position' => $this->faker->jobTitle,
            'hiring_manager' => $this->faker->name,
            'content' => $this->faker->paragraphs(3, true),
            'tone' => 'professional',
            'template' => 'modern',
        ];
    }
}
