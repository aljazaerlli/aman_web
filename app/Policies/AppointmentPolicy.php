<?php

namespace App\Policies;

use App\Models\Appointment;
use Illuminate\Auth\Access\HandlesAuthorization;

class AppointmentPolicy
{
    use HandlesAuthorization;

    public function viewAny($user)
    {
        return true;
    }

    public function view($user, Appointment $appointment)
    {
        // Expert who owns appointment or admin
        if (isset($user->id) && $user->id === $appointment->expert_id) {
            return true;
        }

        return method_exists($user, 'isAdmin') ? $user->isAdmin() : false;
    }

    public function create($user)
    {
        return method_exists($user, 'isExpert') ? $user->isExpert() : false;
    }

    public function update($user, Appointment $appointment)
    {
        return isset($user->id) && $user->id === $appointment->expert_id;
    }

    public function delete($user, Appointment $appointment)
    {
        // Only admin or owning expert can delete
        if (isset($user->id) && $user->id === $appointment->expert_id) {
            return true;
        }

        return method_exists($user, 'isAdmin') ? $user->isAdmin() : false;
    }
}
