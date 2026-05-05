<?php

namespace App\Services;

class HashService
{
    /**
     * Hash the given password using SHA-256 (hex string).
     */
    public function hash(#[\SensitiveParameter] string $password): string
    {
        return hash('sha256', $password);
    }

    /**
     * Determine if the plaintext password matches the stored SHA-256 hash.
     */
    public function verify(#[\SensitiveParameter] string $password, string $hashedPassword): bool
    {
        $stored = strtolower($hashedPassword);
        $candidate = strtolower($this->hash($password));

        return hash_equals($stored, $candidate);
    }
}
