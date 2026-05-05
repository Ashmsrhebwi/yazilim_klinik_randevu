<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AvailableTime extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'provider_id',
        'date',
        'start_time',
        'end_time',
        'is_available',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_available' => 'boolean',
        ];
    }

    /**
     * Get provider of this slot.
     */
    public function provider(): BelongsTo
    {
        return $this->belongsTo(Provider::class);
    }

    /**
     * Get appointment booked for this slot.
     */
    public function appointment(): HasOne
    {
        return $this->hasOne(Appointment::class);
    }

    /**
     * Filter only currently available slots.
     */
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('available_times.is_available', true);
    }

    /**
     * Filter slots by date.
     */
    public function scopeForDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('available_times.date', $date);
    }

    /**
     * Filter slots by provider.
     */
    public function scopeForProvider(Builder $query, int $providerId): Builder
    {
        return $query->where('available_times.provider_id', $providerId);
    }
}
