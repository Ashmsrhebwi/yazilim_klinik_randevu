<?php

namespace Tests\Unit;

use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Models\User;
use App\Models\Provider;
use App\Services\ConflictCheckService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConflictCheckServiceTest extends TestCase
{
    use RefreshDatabase;

    protected ConflictCheckService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ConflictCheckService();
    }

    public function test_it_detects_slot_not_available(): void
    {
        $slot = AvailableTime::factory()->create(['is_available' => false]);
        
        $result = $this->service->checkSlotAvailability($slot->id);
        
        $this->assertFalse($result);
    }

    public function test_it_detects_patient_time_conflict(): void
    {
        $user = User::factory()->create(['role' => 'patient']);
        $date = Carbon::tomorrow()->format('Y-m-d');
        
        // Existing appointment - MUST be confirmed to cause conflict
        $slot = AvailableTime::factory()->create([
            'date' => $date,
            'start_time' => '10:00:00',
            'end_time' => '10:30:00'
        ]);

        Appointment::factory()->create([
            'user_id' => $user->id,
            'provider_id' => $slot->provider_id,
            'available_time_id' => $slot->id,
            'status' => 'confirmed'
        ]);

        // Check overlapping time (10:15 - 10:45 overlaps with 10:00 - 10:30)
        $conflict = $this->service->checkPatientConflict($user->id, $date, '10:15:00', '10:45:00');
        
        $this->assertNotNull($conflict);
    }

    public function test_it_detects_provider_slot_overlap(): void
    {
        $provider = Provider::factory()->create();
        $date = Carbon::tomorrow()->format('Y-m-d');

        // Existing slot
        AvailableTime::factory()->create([
            'provider_id' => $provider->id,
            'date' => $date,
            'start_time' => '14:00:00',
            'end_time' => '15:00:00'
        ]);

        // Check overlap (14:30 - 15:30 overlaps with 14:00 - 15:00)
        $overlap = $this->service->checkProviderConflict($provider->id, $date, '14:30:00', '15:30:00');
        
        $this->assertTrue($overlap);
    }

    public function test_it_validates_booking_rules_successfully(): void
    {
        $user = User::factory()->create(['role' => 'patient']);
        $slot = AvailableTime::factory()->create([
            'is_available' => true,
            'date' => Carbon::tomorrow()->format('Y-m-d'),
            'start_time' => '09:00:00',
            'end_time' => '09:30:00'
        ]);

        $result = $this->service->validateBookingRules($user->id, $slot->id);
        
        $this->assertTrue($result['valid'], $result['error'] ?? '');
    }
}
