<?php

namespace Database\Seeders;

use App\Models\Medication;
use Illuminate\Database\Seeder;

class MedicationSeeder extends Seeder
{
    public function run(): void
    {
        $medications = [
            // Anestésicos
            ['name' => 'Lidocaína 2%', 'generic_name' => 'Lidocaína', 'presentation' => 'Solución inyectable 1.8mL', 'category' => 'Anestésicos', 'unit' => 'caja'],
            ['name' => 'Lidocaína con epinefrina 1:100,000', 'generic_name' => 'Lidocaína + Epinefrina', 'presentation' => 'Solución inyectable 1.8mL', 'category' => 'Anestésicos', 'unit' => 'caja'],
            ['name' => 'Articaína 4%', 'generic_name' => 'Articaína', 'presentation' => 'Solución inyectable 1.8mL', 'category' => 'Anestésicos', 'unit' => 'caja'],
            ['name' => 'Mepivacaína 3%', 'generic_name' => 'Mepivacaína', 'presentation' => 'Solución inyectable 1.8mL', 'category' => 'Anestésicos', 'unit' => 'caja'],

            // Analgésicos
            ['name' => 'Ibuprofeno 400 mg', 'generic_name' => 'Ibuprofeno', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Ibuprofeno 600 mg', 'generic_name' => 'Ibuprofeno', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Ketorolaco 10 mg', 'generic_name' => 'Ketorolaco', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Paracetamol 500 mg', 'generic_name' => 'Paracetamol', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Paracetamol 750 mg', 'generic_name' => 'Paracetamol', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Naproxeno 500 mg', 'generic_name' => 'Naproxeno', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Diclofenaco 50 mg', 'generic_name' => 'Diclofenaco', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],
            ['name' => 'Diclofenaco 100 mg', 'generic_name' => 'Diclofenaco', 'presentation' => 'Tabletas', 'category' => 'Analgésicos', 'unit' => 'caja'],

            // Antibióticos
            ['name' => 'Amoxicilina 500 mg', 'generic_name' => 'Amoxicilina', 'presentation' => 'Cápsulas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Amoxicilina 750 mg', 'generic_name' => 'Amoxicilina', 'presentation' => 'Tabletas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Amoxicilina + Ác. clavulánico 500/125 mg', 'generic_name' => 'Amoxicilina + Ácido clavulánico', 'presentation' => 'Tabletas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Azitromicina 500 mg', 'generic_name' => 'Azitromicina', 'presentation' => 'Tabletas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Clindamicina 300 mg', 'generic_name' => 'Clindamicina', 'presentation' => 'Cápsulas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Metronidazol 250 mg', 'generic_name' => 'Metronidazol', 'presentation' => 'Tabletas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Metronidazol 500 mg', 'generic_name' => 'Metronidazol', 'presentation' => 'Tabletas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Doxiciclina 100 mg', 'generic_name' => 'Doxiciclina', 'presentation' => 'Cápsulas', 'category' => 'Antibióticos', 'unit' => 'caja'],
            ['name' => 'Cefalexina 500 mg', 'generic_name' => 'Cefalexina', 'presentation' => 'Cápsulas', 'category' => 'Antibióticos', 'unit' => 'caja'],

            // Antisépticos
            ['name' => 'Clorhexidina 0.12%', 'generic_name' => 'Clorhexidina', 'presentation' => 'Enjuague bucal 250mL', 'category' => 'Antisépticos', 'unit' => 'pzas'],
            ['name' => 'Clorhexidina 0.05%', 'generic_name' => 'Clorhexidina', 'presentation' => 'Enjuague bucal 250mL', 'category' => 'Antisépticos', 'unit' => 'pzas'],
            ['name' => 'Peróxido de carbamida 10%', 'generic_name' => 'Peróxido de carbamida', 'presentation' => 'Gel 30g', 'category' => 'Antisépticos', 'unit' => 'pzas'],

            // Corticoesteroides
            ['name' => 'Dexametasona 4 mg', 'generic_name' => 'Dexametasona', 'presentation' => 'Tabletas', 'category' => 'Corticoesteroides', 'unit' => 'caja'],
            ['name' => 'Dexametasona 8 mg', 'generic_name' => 'Dexametasona', 'presentation' => 'Tabletas', 'category' => 'Corticoesteroides', 'unit' => 'caja'],
            ['name' => 'Prednisona 20 mg', 'generic_name' => 'Prednisona', 'presentation' => 'Tabletas', 'category' => 'Corticoesteroides', 'unit' => 'caja'],
            ['name' => 'Triamcinolona acetonida', 'generic_name' => 'Triamcinolona acetonida', 'presentation' => 'Pasta dental 5g', 'category' => 'Corticoesteroides', 'unit' => 'pzas'],

            // Flúor
            ['name' => 'Flúor gel 1.23%', 'generic_name' => 'Flúor', 'presentation' => 'Gel 250mL', 'category' => 'Flúor', 'unit' => 'pzas'],
            ['name' => 'Flúor barniz', 'generic_name' => 'Flúor', 'presentation' => 'Barniz 10mL', 'category' => 'Flúor', 'unit' => 'pzas'],
            ['name' => 'Enjuague de flúor 0.05%', 'generic_name' => 'Flúor', 'presentation' => 'Enjuague bucal 500mL', 'category' => 'Flúor', 'unit' => 'pzas'],

            // Otros
            ['name' => 'Benzocaína 20% gel', 'generic_name' => 'Benzocaína', 'presentation' => 'Gel 30g', 'category' => 'Otros', 'unit' => 'pzas'],
            ['name' => 'Óxido de zinc eugenol', 'generic_name' => 'Óxido de zinc + Eugenol', 'presentation' => 'Kit 20g', 'category' => 'Otros', 'unit' => 'caja'],
            ['name' => 'Ácido hialurónico gel', 'generic_name' => 'Ácido hialurónico', 'presentation' => 'Gel 10mL', 'category' => 'Otros', 'unit' => 'pzas'],
            ['name' => 'Mucostatin suspensión', 'generic_name' => 'Nistatina', 'presentation' => 'Suspensión oral 30mL', 'category' => 'Otros', 'unit' => 'pzas'],
        ];

        // Create medications for clinic_id = 1 (default)
        foreach ($medications as $med) {
            Medication::create(array_merge($med, ['clinic_id' => 1]));
        }
    }
}
