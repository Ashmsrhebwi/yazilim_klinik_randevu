<?php

namespace Tests\Unit;

use App\Models\Appointment;
use App\Models\AvailableTime;
use App\Models\User;
use App\Services\AppointmentService;
use App\Services\ConflictCheckService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AppointmentService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AppointmentService(new ConflictCheckService());
    }

    public function test_it_creates_appointment_successfully(): void
    {
        $user = User::factory()->create();
        $slot = AvailableTime::factory()->create([
            'is_available' => true,
            'date' => Carbon::tomorrow()->format('Y-m-d')
        ]);

        $appointment = $this->service->createAppointment($user->id, $slot->id, 'Test notes');

        $this->assertDatabaseHas('appointments', [
            'id' => $appointment->id,
            'user_id' => $user->id,
            'status' => 'confirmed'
        ]);

        $this->assertFalse($slot->fresh()->is_available);
    }

    public function test_it_cancels_appointment_and_frees_slot(): void
    {
        $appointment = Appointment::factory()->create(['status' => 'confirmed']);
        $slot = $appointment->availableTime;
        $slot->update(['is_available' => false]);

        $this->service->cancelAppointment($appointment->id, $appointment->user_id);

        $this->assertEquals('cancelled', $appointment->fresh()->status);
        $this->assertTrue($slot->fresh()->is_available);
    }

    public function test_it_calculates_correct_patient_statistics(): void
    {
        $user = User::factory()->create();
        
        // Create mixed appointments
        Appointment::factory()->count(2)->create(['user_id' => $user->id, 'status' => 'confirmed']);
        Appointment::factory()->create(['user_id' => $user->id, 'status' => 'cancelled']);

        $stats = $this->service->getPatientStatistics($user->id);

        $this->assertEquals(3, $stats['total']);
        $this->assertEquals(2, $stats['upcoming'] + $stats['completed']); // Simplified for test
        $this->assertEquals(1, $stats['cancelled']);
    }
}
