<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    /**
     * Resolve the model instance.
     */
    protected function resolveModel(): Model
    {
        return new User();
    }

    /**
     * Find user by email.
     */
    public function findByEmail(string $email): ?User
    {
        return $this->findOneBy('email', $email);
    }

    /**
     * Get active users.
     */
    public function getActiveUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->where('is_active', true)->all();
    }
}
