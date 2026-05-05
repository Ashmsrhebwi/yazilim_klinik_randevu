<?php

namespace Tests\Feature\Patient;

use App\Models\User;
use App\Models\Provider;
use App\Models\AvailableTime;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_view_providers_list(): void
    {
        $user = User::factory()->create(['role' => 'patient']);
        Provider::factory()->count(3)->create();

        $response = $this->actingAs($user)->get(route('patient.providers.index'));

        $response->assertStatus(200);
        $response->assertViewHas('providers');
    }

    public function test_patient_can_book_an_appointment(): void
    {
        $user = User::factory()->create(['role' => 'patient']);
        $slot = AvailableTime::factory()->create([
            'is_available' => true,
            'date' => Carbon::tomorrow()->format('Y-m-d')
        ]);

        $response = $this->actingAs($user)->post(route('patient.appointments.store'), [
            'available_time_id' => $slot->id,
            'notes' => 'Booking test'
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'available_time_id' => $slot->id
        ]);
        $this->assertFalse($slot->fresh()->is_available);
    }

    public function test_cannot_book_unavailable_slot(): void
    {
        $user = User::factory()->create(['role' => 'patient']);
        $slot = AvailableTime::factory()->create(['is_available' => false]);

        $response = $this->actingAs($user)->post(route('patient.appointments.store'), [
            'available_time_id' => $slot->id
        ]);

        $response->assertSessionHasErrors('available_time_id');
    }
}
