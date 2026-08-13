<?php

namespace App\Policies;

use App\Models\Puesto;
use App\Models\User;

class PuestoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'ADMIN';
    }

    public function view(User $user, Puesto $puesto): bool
    {
        return $user->role === 'ADMIN';
    }

    public function create(User $user): bool
    {
        return $user->role === 'ADMIN';
    }

    public function update(User $user, Puesto $puesto): bool
    {
        return $user->role === 'ADMIN';
    }

    public function delete(User $user, Puesto $puesto): bool
    {
        return $user->role === 'ADMIN';
    }
}
