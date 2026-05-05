<?php

namespace App\Services;

use App\Models\Provider;
use App\Models\AvailableTime;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class ProviderService
{
    /**
     * Get all providers with filtering and pagination.
     */
    public function getAllProviders(array $filters = []): LengthAwarePaginator
    {
        $query = Provider::with('user');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('clinic_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        if (!empty($filters['specialization'])) {
            $query->where('specialization', $filters['specialization']);
        }

        return $query->paginate(12);
    }

    /**
     * Get provider details and available slots for next X days.
     */
    public function getProviderWithAvailableSlots(int $providerId, int $days = 7): array
    {
        $provider = Provider::with('user')->findOrFail($providerId);
        
        $startDate = Carbon::today();
        $endDate = Carbon::today()->addDays($days);

        $slots = AvailableTime::query()
            ->where('provider_id', $providerId)
            ->where('is_available', true)
            ->whereBetween('date', [$startDate->format('Y-m-d'), $endDate->format('Y-m-d')])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(function($slot) {
                return $slot->date->format('Y-m-d');
            });

        return [
            'provider' => $provider,
            'slots' => $slots,
        ];
    }

    /**
     * Get unique specializations for filter dropdown.
     */
    public function getUniqueSpecializations(): Collection
    {
        return Provider::distinct()->pluck('specialization');
    }
}
