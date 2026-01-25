<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface AuthRepositoryInterface
{
    /**
     * Authenticate user and create token
     *
     * @param array $credentials
     * @return array|null
     */
    public function login(array $credentials): ?array;

    /**
     * Revoke user's current token
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool;

    /**
     * Get authenticated user with organization
     *
     * @param User $user
     * @return User
     */
    public function me(User $user): User;
}
