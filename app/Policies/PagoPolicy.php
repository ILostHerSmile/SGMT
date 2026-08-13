<?php

namespace App\Policies;

use App\Models\Pago;
use App\Models\User;

class PagoPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['ADMIN', 'CAJERO']);
    }

    public function view(User $user, Pago $pago): bool
    {
        return in_array($user->role, ['ADMIN', 'CAJERO']);
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['ADMIN', 'CAJERO']);
    }

    public function update(User $user, Pago $pago): bool
    {
        return in_array($user->role, ['ADMIN', 'CAJERO']);
    }

    public function delete(User $user, Pago $pago): bool
    {
        return in_array($user->role, ['ADMIN', 'CAJERO']);
    }
}
