<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\AuthRepositoryInterface;
use App\Services\Contracts\AuthServiceInterface;

class AuthService implements AuthServiceInterface
{
    public function __construct(
        private AuthRepositoryInterface $authRepository
    ) {}

    /**
     * Authenticate user with credentials
     *
     * @param array $credentials
     * @return array|null Returns user and token on success, null on failure
     */
    public function login(array $credentials): ?array
    {
        return $this->authRepository->login($credentials);
    }

    /**
     * Logout user by revoking current token
     *
     * @param User $user
     * @return bool
     */
    public function logout(User $user): bool
    {
        return $this->authRepository->logout($user);
    }

    /**
     * Get authenticated user with organization
     *
     * @param User $user
     * @return User
     */
    public function getCurrentUser(User $user): User
    {
        return $this->authRepository->me($user);
    }
}
