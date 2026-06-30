<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Pacientes
            'patients.view', 'patients.create', 'patients.edit', 'patients.delete',
            // Historia clínica
            'clinical_records.view', 'clinical_records.edit',
            // Citas
            'appointments.view', 'appointments.create', 'appointments.edit', 'appointments.delete',
            // Tratamientos
            'treatments.view', 'treatments.create', 'treatments.edit', 'treatments.delete',
            // Facturación
            'invoices.view', 'invoices.create', 'invoices.edit', 'invoices.delete',
            'payments.view', 'payments.create',
            // Inventario
            'inventory.view', 'inventory.manage',
            // Recetas
            'prescriptions.view', 'prescriptions.create',
            // Reportes
            'reports.view',
            // Admin
            'admin.clinics', 'admin.users', 'admin.settings', 'admin.services',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Super Admin - acceso total (sin restricciones por clínica)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);

        // Admin de clínica
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // Doctor
        $doctor = Role::firstOrCreate(['name' => 'doctor']);
        $doctor->syncPermissions([
            'patients.view', 'patients.create', 'patients.edit',
            'clinical_records.view', 'clinical_records.edit',
            'appointments.view', 'appointments.create', 'appointments.edit',
            'treatments.view', 'treatments.create', 'treatments.edit',
            'invoices.view', 'prescriptions.view', 'prescriptions.create',
            'reports.view',
        ]);

        // Recepcionista
        $receptionist = Role::firstOrCreate(['name' => 'receptionist']);
        $receptionist->syncPermissions([
            'patients.view', 'patients.create', 'patients.edit',
            'appointments.view', 'appointments.create', 'appointments.edit', 'appointments.delete',
            'invoices.view', 'invoices.create', 'payments.view', 'payments.create',
        ]);

        // Paciente (portal)
        $patient = Role::firstOrCreate(['name' => 'patient']);
        $patient->syncPermissions([
            'appointments.view',
        ]);
    }
}
