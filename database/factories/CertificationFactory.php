<?php

namespace Database\Factories;

use App\Models\Certification;
use App\Models\Resume;
use Illuminate\Database\Eloquent\Factories\Factory;

class CertificationFactory extends Factory
{
    protected $model = Certification::class;

    public function definition(): array
    {
        return [
            'resume_id' => Resume::factory(),
            'name' => $this->faker->sentence(3),
            'issuing_organization' => $this->faker->company,
            'issue_date' => $this->faker->date('Y-m'),
            'expiration_date' => $this->faker->date('Y-m'),
            'credential_id' => $this->faker->uuid,
            'credential_url' => $this->faker->url,
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
