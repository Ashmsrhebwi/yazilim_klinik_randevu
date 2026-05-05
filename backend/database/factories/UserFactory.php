<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('tr_TR');

        $firstName = $faker->firstName();
        $lastName = $faker->lastName();
        $name = $firstName.' '.$lastName;

        // +90 5XX XXX XX XX (without leading zero on operator segment)
        $operator = '5'.$faker->numberBetween(10, 99);
        $partA = $faker->numberBetween(100, 999);
        $partB = $faker->numberBetween(10, 99);
        $partC = $faker->numberBetween(10, 99);
        $phone = sprintf('+90 %s %s %s %s', $operator, $partA, $partB, $partC);

        return [
            'name' => $name,
            'email' => $faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            // Stored as SHA-256 hex via User mutator — use plain secret here.
            'password' => 'password',
            'phone' => $phone,
            'role' => $faker->randomElement(['patient', 'provider']),
        ];
    }

    /**
     * Newly created user without a verified email address.
     */
    public function unverified(): static
    {
        return $this->state(fn (): array => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * User with admin role.
     */
    public function admin(): static
    {
        return $this->state(fn (): array => [
            'role' => 'admin',
        ]);
    }

    /**
     * User with patient role.
     */
    public function patient(): static
    {
        return $this->state(fn (): array => [
            'role' => 'patient',
        ]);
    }

    /**
     * User with provider role.
     */
    public function provider(): static
    {
        return $this->state(fn (): array => [
            'role' => 'provider',
        ]);
    }

    /**
     * Fixed password (mutator still applies SHA-256 when persisting plain text).
     */
    public function withPassword(string $plainPassword): static
    {
        return $this->state(fn (): array => [
            'password' => $plainPassword,
        ]);
    }
}
