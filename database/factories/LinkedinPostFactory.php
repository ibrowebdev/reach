<?php

namespace Database\Factories;

use App\Models\LinkedinPost;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class LinkedinPostFactory extends Factory
{
    protected $model = LinkedinPost::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => $this->faker->sentence,
            'topic' => $this->faker->sentence,
            'generated_content' => $this->faker->paragraph,
            'tone' => 'professional',
            'audience' => 'general',
            'hashtags' => ['#test', '#laravel'],
        ];
    }
}
