<?php

namespace App\Policies;

use App\Models\Expert;
use App\Models\Admin;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpertPolicy
{
    use HandlesAuthorization;

    public function viewAny($user)
    {
        return true;
    }

    public function view($user, Expert $expert)
    {
        return true;
    }

    public function create($user)
    {
        // Only admins can create experts
        return method_exists($user, 'isAdmin') ? $user->isAdmin() : false;
    }

    public function update($user, Expert $expert)
    {
        // Admins or the expert themselves
        if (method_exists($user, 'isAdmin') && $user->isAdmin()) {
            return true;
        }

        return isset($user->id) && $user->id === $expert->id;
    }

    public function delete($user, Expert $expert)
    {
        // Prevent deleting yourself and only allow admins otherwise
        if (isset($user->id) && $user->id === $expert->id) {
            return false;
        }

        return method_exists($user, 'isAdmin') ? $user->isAdmin() : false;
    }
}
