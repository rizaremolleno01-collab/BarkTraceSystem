<?php

namespace Database\Seeders;

use App\Models\Dog;
use App\Models\ImpoundRecord;
use Illuminate\Database\Seeder;

class ImpoundRecordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $records = [
            'DOG-DEMO-002' => [
                'date_impounded' => '2026-11-03',
                'location_found' => 'Barangay Guadalupe, Cebu City',
                'reason_for_impoundment' => 'Found roaming without an owner nearby.',
                'remarks' => 'Checked by the campus animal-care team.',
            ],
            'DOG-DEMO-004' => [
                'date_impounded' => '2026-10-28',
                'location_found' => 'Barangay Tisa, Cebu City',
                'reason_for_impoundment' => 'Rescued after being reported alone.',
                'remarks' => 'Archived sample record.',
            ],
        ];

        foreach ($records as $qrCode => $attributes) {
            $dog = Dog::where('qr_code', $qrCode)->firstOrFail();

            ImpoundRecord::firstOrCreate(
                ['dog_id' => $dog->id],
                ['dog_name' => $dog->dog_name] + $attributes,
            );
        }
    }
}
