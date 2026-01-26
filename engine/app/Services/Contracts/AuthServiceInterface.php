<?php

namespace App\Services\Contracts;

use App\Models\User;

interface AuthServiceInterface
{
    /**
     * Authenticate user with credentials
     *
     * @param array $credentials
     * @return array|null Returns user and token on success, null on failure
     */
    public function login(array $credentials): ?array;

    /**
     * Logout user by revoking current token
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
    public function getCurrentUser(User $user): User;
}
