<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Models\Provider;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /** @var list<string> */
    private const DAY_SLOT_STARTS = [
        '09:00:00', '09:30:00', '10:00:00', '10:30:00', '11:00:00', '11:30:00',
        '12:00:00', '12:30:00', '13:00:00', '13:30:00', '14:00:00', '14:30:00',
        '15:00:00', '15:30:00', '16:00:00', '16:30:00',
    ];

    private const BOOKING_COUNT = 15;

    public function run(): void
    {
        DB::transaction(function (): void {
            $this->ensureAdminExists();

            $providers = User::factory()
                ->count(5)
                ->provider()
                ->create()
                ->map(static fn (User $user): Provider => Provider::factory()->for($user)->create())
                ->values()
                ->all();

            User::factory()
                ->count(20)
                ->patient()
                ->create();

            foreach ($providers as $provider) {
                $this->seedProviderAvailability($provider->id);
            }

            for ($i = 0; $i < self::BOOKING_COUNT; $i++) {
                $this->bookOneRandomAppointment();
            }
        });
    }

    private function ensureAdminExists(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@clinic.com'],
            [
                'name' => 'Sistem Yöneticisi',
                'password' => 'password',
                'phone' => '+90 532 100 10 01',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }

    private function bookOneRandomAppointment(): void
    {
        DB::transaction(function (): void {
            $slot = AvailableTime::query()
                ->where('is_available', true)
                ->inRandomOrder()
                ->lockForUpdate()
                ->first();

            if ($slot === null) {
                return;
            }

            $provider = Provider::query()->findOrFail($slot->provider_id);

            $patient = User::query()
                ->where('role', 'patient')
                ->inRandomOrder()
                ->firstOrFail();

            Appointment::factory()
                ->forBooking($patient, $provider, $slot)
                ->create([
                    'status' => fake()->randomElement(['pending', 'confirmed']),
                    'notes' => fake()->optional(0.6)->realText(rand(40, 120)),
                ]);
        });
    }

    private function seedProviderAvailability(int $providerId): void
    {
        $startDay = Carbon::today()->startOfDay();

        for ($d = 0; $d < 14; $d++) {
            $date = $startDay->copy()->addDays($d);

            foreach (self::DAY_SLOT_STARTS as $start) {
                $startCarbon = Carbon::createFromFormat('H:i:s', $start);
                $end = $startCarbon->copy()->addMinutes(30)->format('H:i:s');

                AvailableTime::query()->firstOrCreate(
                    [
                        'provider_id' => $providerId,
                        'date' => $date->toDateString(),
                        'start_time' => $start,
                        'end_time' => $end,
                    ],
                    [
                        'is_available' => true,
                    ]
                );
            }
        }
    }
}
