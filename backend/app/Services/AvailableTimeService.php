<?php

namespace App\Services;

use App\Models\AvailableTime;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AvailableTimeService
{
    /**
     * Get available slots for a provider within a date range.
     */
    public function getAvailableSlotsForProvider(int $providerId, ?string $startDate = null, ?string $endDate = null): Collection
    {
        $start = $startDate ? Carbon::parse($startDate) : Carbon::today();
        $end = $endDate ? Carbon::parse($endDate) : Carbon::today()->addDays(14);

        return AvailableTime::query()
            ->where('provider_id', $providerId)
            ->where('is_available', true)
            ->whereBetween('date', [$start->format('Y-m-d'), $end->format('Y-m-d')])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(function ($slot) {
                return $slot->date->format('Y-m-d');
            });
    }

    /**
     * Get list of dates that have at least one available slot for the provider.
     */
    public function getAvailableDatesForProvider(int $providerId, int $days = 30): array
    {
        return AvailableTime::query()
            ->where('provider_id', $providerId)
            ->where('is_available', true)
            ->whereBetween('date', [Carbon::today()->format('Y-m-d'), Carbon::today()->addDays($days)->format('Y-m-d')])
            ->distinct()
            ->pluck('date')
            ->map(fn($date) => Carbon::parse($date)->format('Y-m-d'))
            ->toArray();
    }
}
