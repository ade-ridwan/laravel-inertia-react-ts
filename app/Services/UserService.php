<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Hash;

/**
 * @property UserRepositoryInterface $repository
 */

class UserService extends BaseService
{
    /**
     * Create a new service instance.
     */
    public function __construct(UserRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User
    {
        return $this->repository->findByEmail($email);
    }

    /**
     * Get active users.
     */
    public function getActiveUsers(): Collection
    {
        return $this->repository->getActiveUsers();
    }

    /**
     * Create a new user with hashed password.
     */
    public function createUser(array $data): User
    {
        $data['password'] = Hash::make($data['password']);

        return $this->create($data);
    }

    /**
     * Update user password.
     */
    public function updatePassword(int|string $id, string $password): bool
    {
        return $this->update($id, [
            'password' => Hash::make($password),
        ]);
    }
}
