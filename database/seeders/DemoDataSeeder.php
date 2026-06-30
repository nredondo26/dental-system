<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Treatment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $clinic = Clinic::where('slug', 'demo')->first();
        if (!$clinic) {
            $this->command->warn('Clínica demo no encontrada. Ejecuta SuperAdminSeeder primero.');
            return;
        }

        $doctor = User::role('doctor')->where('clinic_id', $clinic->id)->first();
        $admin = User::role('admin')->where('clinic_id', $clinic->id)->first();

        if (!$doctor) {
            $this->command->warn('Doctor demo no encontrado.');
            return;
        }

        // --- Patients ---
        $patients = [
            ['code' => 'PAC-00002', 'first_name' => 'Carlos', 'last_name' => 'Martínez Ruiz', 'email' => 'carlos@example.com', 'phone' => '55 1111 2222', 'birth_date' => '1985-03-20', 'gender' => 'male', 'blood_type' => 'A+'],
            ['code' => 'PAC-00003', 'first_name' => 'Ana', 'last_name' => 'González Pérez', 'email' => 'ana@example.com', 'phone' => '55 3333 4444', 'birth_date' => '1992-07-12', 'gender' => 'female', 'blood_type' => 'B+'],
            ['code' => 'PAC-00004', 'first_name' => 'Roberto', 'last_name' => 'Hernández Díaz', 'email' => 'roberto@example.com', 'phone' => '55 5555 6666', 'birth_date' => '1978-11-05', 'gender' => 'male', 'blood_type' => 'O-'],
            ['code' => 'PAC-00005', 'first_name' => 'Laura', 'last_name' => 'Sánchez Vega', 'email' => 'laura@example.com', 'phone' => '55 7777 8888', 'birth_date' => '1995-01-30', 'gender' => 'female', 'blood_type' => 'AB+'],
            ['code' => 'PAC-00006', 'first_name' => 'Pedro', 'last_name' => 'Ramírez López', 'email' => 'pedro@example.com', 'phone' => '55 9999 0000', 'birth_date' => '2000-09-18', 'gender' => 'male', 'blood_type' => 'A-'],
        ];

        $createdPatients = [];
        foreach ($patients as $p) {
            $patient = Patient::firstOrCreate(
                ['code' => $p['code']],
                array_merge($p, ['clinic_id' => $clinic->id, 'active' => true])
            );
            $createdPatients[] = $patient;
        }
        $this->command->info('✓ ' . count($createdPatients) . ' pacientes demo creados.');

        // --- Appointments ---
        $now = Carbon::now();
        $statuses = ['scheduled', 'confirmed', 'completed', 'cancelled'];
        $appointmentsData = [
            ['start' => $now->copy()->subDays(5)->setTime(9, 0), 'end' => $now->copy()->subDays(5)->setTime(9, 30), 'status' => 'completed', 'patient' => 0],
            ['start' => $now->copy()->subDays(3)->setTime(10, 0), 'end' => $now->copy()->subDays(3)->setTime(10, 30), 'status' => 'completed', 'patient' => 1],
            ['start' => $now->copy()->subDays(1)->setTime(11, 0), 'end' => $now->copy()->subDays(1)->setTime(11, 30), 'status' => 'completed', 'patient' => 2],
            ['start' => $now->copy()->addDay()->setTime(9, 0), 'end' => $now->copy()->addDay()->setTime(9, 30), 'status' => 'confirmed', 'patient' => 3],
            ['start' => $now->copy()->addDay()->setTime(10, 0), 'end' => $now->copy()->addDay()->setTime(10, 30), 'status' => 'confirmed', 'patient' => 0],
            ['start' => $now->copy()->addDays(3)->setTime(9, 0), 'end' => $now->copy()->addDays(3)->setTime(9, 30), 'status' => 'scheduled', 'patient' => 4],
            ['start' => $now->copy()->addDays(5)->setTime(11, 0), 'end' => $now->copy()->addDays(5)->setTime(11, 30), 'status' => 'scheduled', 'patient' => 1],
            ['start' => $now->copy()->subDays(7)->setTime(9, 0), 'end' => $now->copy()->subDays(7)->setTime(9, 30), 'status' => 'cancelled', 'patient' => 3],
        ];

        foreach ($appointmentsData as $a) {
            Appointment::firstOrCreate(
                ['start_at' => $a['start'], 'patient_id' => $createdPatients[$a['patient']]->id],
                [
                    'clinic_id'  => $clinic->id,
                    'doctor_id'  => $doctor->id,
                    'end_at'     => $a['end'],
                    'title'      => 'Consulta general',
                    'status'     => $a['status'],
                ]
            );
        }
        $this->command->info('✓ ' . count($appointmentsData) . ' citas demo creadas.');

        // --- Services (already seeded via ServiceSeeder) ---
        $services = \App\Models\Service::where('clinic_id', $clinic->id)->get();

        // --- Treatments ---
        foreach ($createdPatients as $i => $patient) {
            if ($i >= 3) break;
            $service = $services->random();
            $perfAt = $now->copy()->subDays($i * 2 + 1);
            Treatment::firstOrCreate(
                ['patient_id' => $patient->id, 'name' => $service->name, 'performed_at' => $perfAt->toDateString()],
                [
                    'clinic_id'     => $clinic->id,
                    'doctor_id'     => $doctor->id,
                    'service_id'    => $service->id,
                    'tooth_number'  => (string) rand(11, 48),
                    'description'   => 'Tratamiento: ' . $service->name,
                    'status'        => 'completed',
                ]
            );
        }
        $this->command->info('✓ Tratamientos demo creados.');

        // --- Invoices & Payments ---
        $invoiceStatuses = ['paid', 'partial', 'sent'];
        foreach ($createdPatients as $i => $patient) {
            $total = rand(500, 3000);
            $status = $invoiceStatuses[min($i, 2)];
            $paid = $status === 'paid' ? $total : ($status === 'partial' ? intval($total * 0.5) : 0);

            $taxAmount = round($total * 0.16, 2);
            $invNumber = 'INV-' . str_pad($i + 2, 5, '0', STR_PAD_LEFT);
            $invoice = Invoice::firstOrCreate(
                ['invoice_number' => $invNumber],
                [
                    'clinic_id'      => $clinic->id,
                    'patient_id'     => $patient->id,
                    'issue_date'     => $now->copy()->subDays(($i + 1) * 3),
                    'due_date'       => $now->copy()->subDays(($i + 1) * 3)->addDays(30),
                    'total'          => $total,
                    'subtotal'       => $total - $taxAmount,
                    'tax_amount'     => $taxAmount,
                    'status'         => $status,
                    'notes'          => 'Factura demo #' . ($i + 1),
                ]
            );

            if ($services->count() > 0) {
                $svc = $services->get($i % $services->count());
                InvoiceItem::firstOrCreate(
                    ['invoice_id' => $invoice->id, 'description' => $svc->name],
                    [
                        'service_id' => $svc->id,
                        'quantity'   => 1,
                        'unit_price' => $total,
                        'total'      => $total,
                    ]
                );
            }

            if ($paid > 0) {
                Payment::firstOrCreate(
                    ['reference' => 'PAG-DEMO-' . ($i + 1)],
                    [
                        'clinic_id'    => $clinic->id,
                        'invoice_id'   => $invoice->id,
                        'patient_id'   => $patient->id,
                        'amount'       => $paid,
                        'method'       => ['cash', 'card', 'transfer'][$i % 3],
                        'payment_date' => $now->copy()->subDays(($i + 1) * 2),
                    ]
                );
            }
        }
        $this->command->info('✓ ' . count($createdPatients) . ' facturas demo creadas.');

        // --- Prescriptions ---
        $medications = \App\Models\Medication::where('clinic_id', $clinic->id)->get();
        foreach ($createdPatients as $i => $patient) {
            $prescribedAt = $now->copy()->subDays($i * 3);
            $prescription = Prescription::firstOrCreate(
                ['patient_id' => $patient->id, 'prescribed_at' => $prescribedAt],
                [
                    'clinic_id'    => $clinic->id,
                    'doctor_id'    => $doctor->id,
                    'diagnosis'    => 'Diagnóstico demo #' . ($i + 1),
                    'notes'        => 'Tomar según indicación.',
                ]
            );

            if ($medications->count() > 0) {
                $med = $medications->get($i % $medications->count());
                PrescriptionItem::firstOrCreate(
                    ['prescription_id' => $prescription->id, 'medication' => $med->name],
                    [
                        'medication_id' => $med->id,
                        'dosage'        => '1 tableta',
                        'frequency'     => 'Cada 8 horas',
                        'duration'      => '7 días',
                        'instructions'  => 'Después de cada comida',
                    ]
                );
            }
        }
        $this->command->info('✓ ' . count($createdPatients) . ' recetas demo creadas.');

        $this->command->info('');
        $this->command->info('✅ Datos demo generados correctamente.');
    }
}
