<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'doctor', 'receptionist']);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        return $user->clinic_id === $invoice->clinic_id || $user->hasRole('super-admin');
    }

    public function create(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'doctor', 'receptionist']);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $user->clinic_id === $invoice->clinic_id && $user->hasRole('admin');
    }

    public function delete(User $user, Invoice $invoice): bool
    {
        return $user->clinic_id === $invoice->clinic_id && $user->hasRole('admin');
    }
}
