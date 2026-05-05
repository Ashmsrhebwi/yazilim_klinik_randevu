<?php

namespace Database\Factories;

use App\Models\AvailableTime;
use App\Models\Provider;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AvailableTime>
 */
class AvailableTimeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $date = Carbon::instance(fake()->dateTimeBetween('today', '+30 days'))->startOfDay();

        $slotStarts = [
            '09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00',
            '12:00:00', '12:30:00', '13:00:00', '13:30:00', '14:00:00', '14:30:00',
            '15:00:00', '15:30:00', '16:00:00', '16:30:00',
        ];
        $start = fake()->randomElement($slotStarts);
        $startCarbon = Carbon::createFromFormat('H:i:s', $start);
        $end = $startCarbon->copy()->addMinutes(30)->format('H:i:s');

        return [
            'provider_id' => Provider::factory(),
            'date' => $date->toDateString(),
            'start_time' => $start,
            'end_time' => $end,
            'is_available' => true,
        ];
    }
}
