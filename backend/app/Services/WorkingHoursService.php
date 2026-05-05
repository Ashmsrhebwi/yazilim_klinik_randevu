<?php

namespace App\Services;

use App\Models\AvailableTime;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Exception;
use Illuminate\Support\Facades\DB;

class WorkingHoursService
{
    /**
     * Generate available time slots for a provider.
     */
    public function generateTimeSlots(int $providerId, string $startDate, string $endDate, array $daysOfWeek, string $startTime, string $endTime, int $duration): int
    {
        $createdCount = 0;
        $period = CarbonPeriod::create($startDate, $endDate);

        return DB::transaction(function () use ($period, $daysOfWeek, $startTime, $endTime, $duration, $providerId, &$createdCount) {
            foreach ($period as $date) {
                // Check if the current day is in the selected days of week
                if (!in_array($date->dayOfWeek, $daysOfWeek)) {
                    continue;
                }

                $slotStart = Carbon::parse($date->format('Y-m-d') . ' ' . $startTime);
                $dayEnd = Carbon::parse($date->format('Y-m-d') . ' ' . $endTime);

                while ($slotStart->copy()->addMinutes($duration)->lte($dayEnd)) {
                    $nextSlotStart = $slotStart->copy();
                    $nextSlotEnd = $slotStart->copy()->addMinutes($duration);

                    // Check for overlap with existing slots
                    $exists = AvailableTime::where('provider_id', $providerId)
                        ->where('date', $date->format('Y-m-d'))
                        ->where(function ($q) use ($nextSlotStart, $nextSlotEnd) {
                            $q->where(function($sq) use ($nextSlotStart, $nextSlotEnd) {
                                $sq->where('start_time', '<', $nextSlotEnd->format('H:i:s'))
                                   ->where('end_time', '>', $nextSlotStart->format('H:i:s'));
                            });
                        })
                        ->exists();

                    if (!$exists) {
                        AvailableTime::create([
                            'provider_id'  => $providerId,
                            'date'         => $date->format('Y-m-d'),
                            'start_time'   => $nextSlotStart->format('H:i:s'),
                            'end_time'     => $nextSlotEnd->format('H:i:s'),
                            'is_available' => true,
                        ]);
                        $createdCount++;
                    }

                    $slotStart->addMinutes($duration);
                }
            }
            return $createdCount;
        });
    }

    /**
     * Get the provider's full schedule for a date range.
     */
    public function getProviderSchedule(int $providerId, string $startDate, string $endDate)
    {
        return AvailableTime::where('provider_id', $providerId)
            ->with('appointment.user')
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn($slot) => $slot->date->format('Y-m-d'));
    }

    /**
     * Delete an available slot if it has no appointments.
     * 
     * @throws Exception
     */
    public function deleteAvailableSlot(int $slotId, int $providerId): bool
    {
        $slot = AvailableTime::where('id', $slotId)
            ->where('provider_id', $providerId)
            ->with('appointment')
            ->firstOrFail();

        if ($slot->appointment && $slot->appointment->status !== 'cancelled') {
            throw new Exception(__('Cannot delete a slot that has an active appointment.'));
        }

        return $slot->delete();
    }

    /**
     * Toggle the availability of a single slot.
     */
    public function toggleSlotAvailability(int $slotId, int $providerId): AvailableTime
    {
        $slot = AvailableTime::where('id', $slotId)
            ->where('provider_id', $providerId)
            ->with('appointment')
            ->firstOrFail();

        if ($slot->appointment && $slot->appointment->status !== 'cancelled') {
            throw new Exception(__('Cannot toggle status of a booked slot.'));
        }

        $slot->is_available = !$slot->is_available;
        $slot->save();

        return $slot;
    }

    /**
     * Bulk toggle availability for multiple slots.
     */
    public function bulkToggleSlots(array $slotIds, int $providerId, ?bool $makeAvailable = null): array
    {
        $slots = AvailableTime::whereIn('id', $slotIds)
            ->where('provider_id', $providerId)
            ->with('appointment')
            ->get();

        $updated = [];
        $skipped = [];

        foreach ($slots as $slot) {
            if ($slot->appointment && $slot->appointment->status !== 'cancelled') {
                $skipped[] = $slot->id;
                continue;
            }

            $slot->is_available = $makeAvailable ?? !$slot->is_available;
            $slot->save();
            $updated[] = $slot->id;
        }

        return [
            'updated' => $updated,
            'skipped' => $skipped
        ];
    }
}
