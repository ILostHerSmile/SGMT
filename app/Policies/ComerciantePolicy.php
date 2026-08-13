<?php

namespace App\Policies;

use App\Models\Comerciante;
use App\Models\User;

class ComerciantePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'ADMIN';
    }

    public function view(User $user, Comerciante $comerciante): bool
    {
        return $user->role === 'ADMIN';
    }

    public function create(User $user): bool
    {
        return $user->role === 'ADMIN';
    }

    public function update(User $user, Comerciante $comerciante): bool
    {
        return $user->role === 'ADMIN';
    }

    public function delete(User $user, Comerciante $comerciante): bool
    {
        return $user->role === 'ADMIN';
    }
}
