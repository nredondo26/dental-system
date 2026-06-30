<?php namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $clinics = \App\Models\Clinic::all();
        if ($clinics->isEmpty()) {
            $this->command->info('No clinics found — skip ServiceSeeder');
            return;
        }

        $services = [
            ['name' => 'Consulta General',         'category' => 'consulta',      'price' => 500,   'duration_minutes' => 30],
            ['name' => 'Consulta de Urgencia',     'category' => 'consulta',      'price' => 700,   'duration_minutes' => 30],
            ['name' => 'Consulta Especializada',   'category' => 'consulta',      'price' => 800,   'duration_minutes' => 45],

            ['name' => 'Limpieza Dental (Profilaxis)', 'category' => 'higiene',   'price' => 600,   'duration_minutes' => 45],
            ['name' => 'Limpieza Profunda (Curetaje)', 'category' => 'higiene',   'price' => 1200,  'duration_minutes' => 60],
            ['name' => 'Destartraje',               'category' => 'higiene',      'price' => 800,   'duration_minutes' => 45],
            ['name' => 'Pulido Dental',             'category' => 'higiene',      'price' => 400,   'duration_minutes' => 20],
            ['name' => 'Aplicación de Flúor',       'category' => 'higiene',      'price' => 350,   'duration_minutes' => 15],

            ['name' => 'Extracción Simple',         'category' => 'cirugia',      'price' => 800,   'duration_minutes' => 30],
            ['name' => 'Extracción Compleja',       'category' => 'cirugia',      'price' => 1500,  'duration_minutes' => 60],
            ['name' => 'Cirugía de Terceros Molares', 'category' => 'cirugia',    'price' => 2500,  'duration_minutes' => 90],
            ['name' => 'Exodoncia',                  'category' => 'cirugia',     'price' => 900,   'duration_minutes' => 30],
            ['name' => 'Apicoformación',             'category' => 'cirugia',     'price' => 2000,  'duration_minutes' => 60],
            ['name' => 'Frenectomía',                'category' => 'cirugia',     'price' => 1800,  'duration_minutes' => 45],
            ['name' => 'Gingivectomía',              'category' => 'cirugia',     'price' => 1500,  'duration_minutes' => 45],
            ['name' => 'Biopisias Orales',           'category' => 'cirugia',     'price' => 1800,  'duration_minutes' => 45],

            ['name' => 'Resina Compuesta (1 cara)',  'category' => 'operatoria',  'price' => 800,   'duration_minutes' => 30],
            ['name' => 'Resina Compuesta (2 caras)', 'category' => 'operatoria',  'price' => 1100,  'duration_minutes' => 40],
            ['name' => 'Resina Compuesta (3 caras)', 'category' => 'operatoria',  'price' => 1400,  'duration_minutes' => 50],
            ['name' => 'Amalgama',                    'category' => 'operatoria', 'price' => 700,   'duration_minutes' => 30],
            ['name' => 'Incrustación',                'category' => 'operatoria', 'price' => 2500,  'duration_minutes' => 60],
            ['name' => 'Corona Dental',               'category' => 'operatoria', 'price' => 4500,  'duration_minutes' => 90],
            ['name' => 'Puente Dental',               'category' => 'operatoria', 'price' => 9500,  'duration_minutes' => 120],

            ['name' => 'Radiografía Periapical',     'category' => 'diagnostico', 'price' => 200,   'duration_minutes' => 10],
            ['name' => 'Radiografía Panorámica',     'category' => 'diagnostico', 'price' => 500,   'duration_minutes' => 15],
            ['name' => 'Radiografía Cefalométrica',  'category' => 'diagnostico', 'price' => 600,   'duration_minutes' => 15],
            ['name' => 'Cone Beam (CBCT)',           'category' => 'diagnostico', 'price' => 2500,  'duration_minutes' => 30],
            ['name' => 'Impresión Digital (Scanner)','category' => 'diagnostico', 'price' => 800,   'duration_minutes' => 20],
            ['name' => 'Modelos de Estudio',         'category' => 'diagnostico', 'price' => 600,   'duration_minutes' => 30],

            ['name' => 'Blanqueamiento Ambulatorio', 'category' => 'estetica',    'price' => 3500,  'duration_minutes' => 30],
            ['name' => 'Blanqueamiento Clínico',     'category' => 'estetica',    'price' => 5000,  'duration_minutes' => 90],
            ['name' => 'Carillas de Resina',         'category' => 'estetica',    'price' => 2500,  'duration_minutes' => 60],
            ['name' => 'Carillas de Porcelana',      'category' => 'estetica',    'price' => 5500,  'duration_minutes' => 90],
            ['name' => 'Contorno Gingival',          'category' => 'estetica',    'price' => 1200,  'duration_minutes' => 30],

            ['name' => 'Endodoncia (Unirradicular)', 'category' => 'endodoncia',  'price' => 2500,  'duration_minutes' => 60],
            ['name' => 'Endodoncia (Birradicular)',  'category' => 'endodoncia',  'price' => 3500,  'duration_minutes' => 75],
            ['name' => 'Endodoncia (Multirradicular)','category' => 'endodoncia', 'price' => 4500,  'duration_minutes' => 90],
            ['name' => 'Retratamiento Endodóntico',  'category' => 'endodoncia',  'price' => 5500,  'duration_minutes' => 90],
            ['name' => 'Apertura de Urgencia',       'category' => 'endodoncia',  'price' => 800,   'duration_minutes' => 30],
            ['name' => 'Pulpectomía',                 'category' => 'endodoncia', 'price' => 1500,  'duration_minutes' => 45],

            ['name' => 'Prótesis Parcial Removible',   'category' => 'protesis',  'price' => 7500,  'duration_minutes' => 120],
            ['name' => 'Prótesis Total',               'category' => 'protesis',  'price' => 15000, 'duration_minutes' => 180],
            ['name' => 'Reparación de Prótesis',       'category' => 'protesis',  'price' => 1500,  'duration_minutes' => 45],
            ['name' => 'Rebase de Prótesis',           'category' => 'protesis',  'price' => 2000,  'duration_minutes' => 60],

            ['name' => 'Férula de Relajación (Placa Brux)', 'category' => 'ortodoncia', 'price' => 3000, 'duration_minutes' => 60],
            ['name' => 'Mantenedor de Espacio',        'category' => 'ortodoncia', 'price' => 2000,  'duration_minutes' => 45],
            ['name' => 'Ortodoncia Integral (bimax)',  'category' => 'ortodoncia', 'price' => 35000, 'duration_minutes' => 120],

            ['name' => 'Selladores de Fosetas',        'category' => 'prevencion','price' => 300,   'duration_minutes' => 15],
            ['name' => 'Revisión y Educación',         'category' => 'prevencion','price' => 250,   'duration_minutes' => 20],
            ['name' => 'Profilaxis Infantil',          'category' => 'prevencion','price' => 400,   'duration_minutes' => 25],
        ];

        foreach ($clinics as $clinic) {
            foreach ($services as $svc) {
                Service::firstOrCreate(
                    ['clinic_id' => $clinic->id, 'name' => $svc['name']],
                    $svc + ['clinic_id' => $clinic->id]
                );
            }
        }

        $this->command->info('Seeded ' . count($services) . ' services for ' . $clinics->count() . ' clinics');
    }
}
