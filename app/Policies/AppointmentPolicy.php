<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'doctor', 'receptionist']);
    }

    public function view(User $user, Appointment $appointment): bool
    {
        return $user->clinic_id === $appointment->clinic_id || $user->hasRole('super-admin');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'doctor', 'receptionist']);
    }

    public function update(User $user, Appointment $appointment): bool
    {
        return $user->clinic_id === $appointment->clinic_id && $user->hasAnyRole(['super-admin', 'admin', 'doctor']);
    }

    public function delete(User $user, Appointment $appointment): bool
    {
        return $user->clinic_id === $appointment->clinic_id && $user->hasRole('admin');
    }
}
