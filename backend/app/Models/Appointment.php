<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'provider_id',
        'available_time_id',
        'status',
        'notes',
    ];

    /**
     * Get patient user for this appointment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get provider for this appointment.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get the booked time slot.
     */
    public function availableTime(): BelongsTo
    {
        return $this->belongsTo(AvailableTime::class);
    }

    /**
     * Filter appointments by user.
     */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('appointments.user_id', $userId);
    }

    /**
     * Filter appointments by provider.
     */
    public function scopeForProvider(Builder $query, int $providerId): Builder
    {
        return $query->where('appointments.provider_id', $providerId);
    }

    /**
     * Filter appointments by status.
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('appointments.status', $status);
    }

    /**
     * Cancel this appointment and free related slot.
     */
    public function cancel(): bool
    {
        return DB::transaction(function (): bool {
            $this->status = 'cancelled';
            $appointmentSaved = $this->save();

            $slot = $this->availableTime()->first();
            if ($slot !== null) {
                $slot->is_available = true;
                $slot->save();
            }

            return $appointmentSaved;
        });
    }
}
