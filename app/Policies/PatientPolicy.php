<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'doctor', 'receptionist']);
    }

    public function view(User $user, Patient $patient): bool
    {
        return $user->clinic_id === $patient->clinic_id || $user->hasRole('super-admin');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'doctor', 'receptionist']);
    }

    public function update(User $user, Patient $patient): bool
    {
        return $user->clinic_id === $patient->clinic_id && $user->hasAnyRole(['super-admin', 'admin', 'doctor']);
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $user->clinic_id === $patient->clinic_id && $user->hasRole('admin');
    }
}
