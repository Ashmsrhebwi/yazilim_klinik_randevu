<?php

namespace App\Auth;

use App\Services\HashService;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable as UserContract;
use Illuminate\Contracts\Hashing\Hasher as HasherContract;

/**
 * Eloquent-backed user provider that validates passwords with SHA-256 instead of bcrypt.
 *
 * Laravel's SessionGuard calls {@see rehashPasswordIfRequired()} after login; that path is bcrypt-oriented,
 * so it is overridden to a no-op for fixed SHA-256 digests stored in {@see User::getAuthPassword()}.
 */
class CustomUserProvider extends EloquentUserProvider
{
    public function __construct(
        HasherContract $hasher,
        string $model,
        protected HashService $hashService,
    ) {
        parent::__construct($hasher, $model);
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function validateCredentials(UserContract $user, #[\SensitiveParameter] array $credentials): bool
    {
        if (! array_key_exists('password', $credentials) || $credentials['password'] === null) {
            return false;
        }

        $plain = (string) $credentials['password'];

        $hashed = $user->getAuthPassword();

        if ($hashed === null || $hashed === '') {
            return false;
        }

        return $this->hashService->verify($plain, (string) $hashed);
    }

    /**
     * @param  array<string, mixed>  $credentials
     */
    public function rehashPasswordIfRequired(UserContract $user, #[\SensitiveParameter] array $credentials, bool $force = false): void
    {
        // SHA-256 digests do not participate in Laravel's bcrypt rehash flow.
    }
}
