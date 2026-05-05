<?php

namespace App\Models;

use App\Services\HashService;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
        ];
    }

    /**
     * Persist passwords using SHA-256 via {@see HashService::hash()} (already-hashed hex is stored verbatim).
     */
    public function setPasswordAttribute(string $value): void
    {
        if (Str::isMatch('/^[a-f0-9]{64}$/i', $value)) {
            $this->attributes['password'] = strtolower($value);

            return;
        }

        $service = app(HashService::class);
        $this->attributes['password'] = $service->hash($value);
    }

    /**
     * Get provider profile for this user.
     */
    public function provider(): HasOne
    {
        return $this->hasOne(Provider::class);
    }

    /**
     * Get appointments created by this user.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Filter only patient users.
     */
    public function scopePatients(Builder $query): Builder
    {
        return $query->where('role', 'patient');
    }

    /**
     * Filter only provider users.
     */
    public function scopeProviders(Builder $query): Builder
    {
        return $query->where('role', 'provider');
    }

    /**
     * Determine if this user has provider role.
     */
    public function isProvider(): bool
    {
        return $this->role === 'provider';
    }

    /**
     * Determine if this user has patient role.
     */
    public function isPatient(): bool
    {
        return $this->role === 'patient';
    }
}
