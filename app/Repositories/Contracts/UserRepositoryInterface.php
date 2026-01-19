<?php

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface extends RepositoryInterface
{
    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User;

    /**
     * Get active users.
     */
    public function getActiveUsers(): \Illuminate\Database\Eloquent\Collection;
}
