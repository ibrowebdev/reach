<?php

namespace Database\Factories;

use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShortUrlFactory extends Factory
{
    protected $model = ShortUrl::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'original_url' => $this->faker->url,
            'slug' => Str::random(6),
            'clicks' => $this->faker->numberBetween(0, 100),
        ];
    }
}
