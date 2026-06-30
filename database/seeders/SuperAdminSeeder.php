<?php

namespace Database\Seeders;

use App\Models\Clinic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Clínica demo
        $clinic = Clinic::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name'          => 'Clínica Demo',
                'email'         => 'demo@dental.test',
                'phone'         => '55 1234 5678',
                'primary_color' => '#0d6efd',
                'currency'      => 'MXN',
                'locale'        => 'es',
                'active'        => true,
            ]
        );

        // Super Admin (sin clínica)
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@dental.test'],
            [
                'name'     => 'Super Administrador',
                'password' => Hash::make('password'),
                'active'   => true,
                'locale'   => 'es',
            ]
        );
        $superAdmin->assignRole('super-admin');

        // Admin de clínica demo
        $admin = User::firstOrCreate(
            ['email' => 'admin@demo.test'],
            [
                'clinic_id' => $clinic->id,
                'name'      => 'Administrador Demo',
                'password'  => Hash::make('password'),
                'active'    => true,
                'locale'    => 'es',
            ]
        );
        $admin->assignRole('admin');

        // Doctor demo
        $doctor = User::firstOrCreate(
            ['email' => 'doctor@demo.test'],
            [
                'clinic_id' => $clinic->id,
                'name'      => 'Dr. Juan García',
                'password'  => Hash::make('password'),
                'active'    => true,
                'locale'    => 'es',
            ]
        );
        $doctor->assignRole('doctor');

        // Recepcionista demo
        $receptionist = User::firstOrCreate(
            ['email' => 'recepcion@demo.test'],
            [
                'clinic_id' => $clinic->id,
                'name'      => 'Recepcionista Demo',
                'password'  => Hash::make('password'),
                'active'    => true,
                'locale'    => 'es',
            ]
        );
        $receptionist->assignRole('receptionist');

        // Paciente demo (portal)
        $patientUser = User::firstOrCreate(
            ['email' => 'paciente@demo.test'],
            [
                'clinic_id' => $clinic->id,
                'name'      => 'María López',
                'password'  => Hash::make('password'),
                'active'    => true,
                'locale'    => 'es',
            ]
        );
        $patientUser->assignRole('patient');

        // Crear ficha de paciente vinculada por email
        \App\Models\Patient::firstOrCreate(
            ['email' => 'paciente@demo.test'],
            [
                'clinic_id' => $clinic->id,
                'code'      => 'PAC-00001',
                'first_name' => 'María',
                'last_name'  => 'López García',
                'phone'      => '55 9876 5432',
                'birth_date' => '1990-05-15',
                'gender'     => 'female',
                'blood_type' => 'O+',
                'active'     => true,
            ]
        );

        $this->command->info('✓ Super Admin: superadmin@dental.test / password');
        $this->command->info('✓ Admin Demo:  admin@demo.test / password');
        $this->command->info('✓ Doctor Demo: doctor@demo.test / password');
        $this->command->info('✓ Patient Demo: paciente@demo.test / password');
    }
}
