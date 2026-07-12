<?php

namespace Whilesmart\Leads\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Whilesmart\Leads\Enums\LeadStatus;
use Whilesmart\Leads\Models\Lead;

class LeadFactory extends Factory
{
    protected $model = Lead::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'channel' => $this->faker->randomElement(['web', 'referral', 'social', 'event']),
            'source' => $this->faker->company(),
            'source_url' => $this->faker->url(),
            'contact_email' => $this->faker->safeEmail(),
            'score' => $this->faker->numberBetween(0, 100),
            'status' => LeadStatus::New->value,
        ];
    }

    public function qualified(): static
    {
        return $this->state(fn () => ['status' => LeadStatus::Qualified->value]);
    }
}
