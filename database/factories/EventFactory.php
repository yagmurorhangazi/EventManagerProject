<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Varsayılan durum: yayında, yaklaşan ve yer olan bir etkinlik.
 *
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = 'Etkinlik '.fake()->unique()->numberBetween(1, 100_000);
        $startsAt = CarbonImmutable::now()->addDays(fake()->numberBetween(2, 60))->setTime(19, 0);

        return [
            'organizer_id' => User::factory()->organizer(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'description' => fake()->paragraph(),
            'venue' => fake()->company(),
            'address' => fake()->address(),
            'starts_at' => $startsAt,
            'ends_at' => $startsAt->addHours(2),
            'capacity' => 50,
            'status' => EventStatus::Published,
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => EventStatus::Draft]);
    }

    public function cancelled(): static
    {
        return $this->state(['status' => EventStatus::Cancelled]);
    }

    public function past(): static
    {
        return $this->startingAt(CarbonImmutable::now()->subWeek());
    }

    public function startingAt(CarbonImmutable $startsAt): static
    {
        return $this->state(['starts_at' => $startsAt, 'ends_at' => $startsAt->addHours(2)]);
    }
}
