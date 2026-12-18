<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\OrganizerApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizerApplication>
 */
class OrganizerApplicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'motivation' => fake()->paragraph(),
            'status' => ApplicationStatus::Pending,
        ];
    }

    public function approved(): static
    {
        return $this->reviewed(ApplicationStatus::Approved);
    }

    public function rejected(): static
    {
        return $this->reviewed(ApplicationStatus::Rejected);
    }

    private function reviewed(ApplicationStatus $status): static
    {
        return $this->state([
            'status' => $status,
            'reviewed_by' => User::factory()->admin(),
            'reviewed_at' => now(),
        ]);
    }
}
