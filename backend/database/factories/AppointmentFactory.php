<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Appointment>
 */
class AppointmentFactory extends Factory
{
    /**
     * Configure the factory.
     */
    public function configure(): static
    {
        return $this->afterCreating(function (Appointment $appointment): void {
            $slot = AvailableTime::query()->find($appointment->available_time_id);
            if ($slot === null || ! $slot->is_available) {
                return;
            }

            $slot->forceFill(['is_available' => false])->save();
        });
    }

    /**
     * Define the model's default state (coherent patient + provider-owned slot).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->patient(),
            'provider_id' => Provider::factory(),
            'available_time_id' => function (array $attributes): int {
                return AvailableTime::factory()
                    ->create([
                        'provider_id' => $attributes['provider_id'],
                        'is_available' => true,
                    ])
                    ->getKey();
            },
            'status' => fake()->randomElement(['pending', 'confirmed']),
            'notes' => fake()->optional(0.65)->sentence(),
        ];
    }

    /**
     * Bind appointment to existing patient user, provider, and availability slot.
     */
    public function forBooking(User $patient, Provider $provider, AvailableTime $slot): static
    {
        return $this->state(fn (): array => [
            'user_id' => $patient->id,
            'provider_id' => $provider->id,
            'available_time_id' => $slot->id,
        ]);
    }
}
