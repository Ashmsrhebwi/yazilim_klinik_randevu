<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Provider extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'specialization',
        'clinic_name',
        'description',
    ];

    /**
     * Get the owning user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get available time slots for this provider.
     */
    public function availableTimes(): HasMany
    {
        return $this->hasMany(AvailableTime::class);
    }

    /**
     * Get appointments for this provider.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }
}
