<?php

namespace Database\Seeders;

use App\Models\Dog;
use Illuminate\Database\Seeder;

class DogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dogs = [
            [
                'qr_code' => 'DOG-DEMO-001',
                'dog_name' => 'Mochi',
                'breed' => 'Aspin',
                'age' => 2,
                'gender' => 'Female',
                'color' => 'Brown and white',
                'date_impounded' => '2026-11-02',
                'location_found' => 'Barangay Lahug, Cebu City',
                'dog_status' => 'available',
                'description' => 'Friendly and ready for a loving home.',
                'capture_location' => 'Barangay Lahug, Cebu City',
                'apprehension_date' => '2026-11-02 09:30:00',
                'cage_number' => 'C-01',
                'owner_name' => null,
                'status' => 1,
            ],
            [
                'qr_code' => 'DOG-DEMO-002',
                'dog_name' => 'Shadow',
                'breed' => 'Labrador mix',
                'age' => 4,
                'gender' => 'Male',
                'color' => 'Black',
                'date_impounded' => '2026-11-03',
                'location_found' => 'Barangay Guadalupe, Cebu City',
                'dog_status' => 'impounded',
                'description' => 'Calm and people-friendly.',
                'capture_location' => 'Barangay Guadalupe, Cebu City',
                'apprehension_date' => '2026-11-03 14:15:00',
                'cage_number' => 'C-02',
                'owner_name' => null,
                'status' => 1,
            ],
            [
                'qr_code' => 'DOG-DEMO-003',
                'dog_name' => 'Goldie',
                'breed' => 'Shih Tzu',
                'age' => 3,
                'gender' => 'Female',
                'color' => 'White and gold',
                'date_impounded' => '2026-11-04',
                'location_found' => 'Barangay Mabolo, Cebu City',
                'dog_status' => 'adopted',
                'description' => 'A gentle companion.',
                'capture_location' => 'Barangay Mabolo, Cebu City',
                'apprehension_date' => '2026-11-04 11:00:00',
                'cage_number' => 'C-03',
                'owner_name' => 'Demo Owner 1',
                'status' => 1,
            ],
            [
                'qr_code' => 'DOG-DEMO-004',
                'dog_name' => 'Teddy',
                'breed' => 'Aspin',
                'age' => 1,
                'gender' => 'Male',
                'color' => 'Black and tan',
                'date_impounded' => '2026-10-28',
                'location_found' => 'Barangay Tisa, Cebu City',
                'dog_status' => 'impounded',
                'description' => 'A young dog in care.',
                'capture_location' => 'Barangay Tisa, Cebu City',
                'apprehension_date' => '2026-10-28 08:45:00',
                'cage_number' => 'C-04',
                'owner_name' => null,
                'status' => 0,
            ],
            [
                'qr_code' => 'DOG-DEMO-005',
                'dog_name' => 'Cream',
                'breed' => 'Poodle mix',
                'age' => 5,
                'gender' => 'Female',
                'color' => 'Cream',
                'date_impounded' => '2026-11-06',
                'location_found' => 'Barangay Banilad, Cebu City',
                'dog_status' => 'available',
                'description' => 'Looking for a patient and caring family.',
                'capture_location' => 'Barangay Banilad, Cebu City',
                'apprehension_date' => '2026-11-06 16:20:00',
                'cage_number' => 'C-05',
                'owner_name' => 'Demo Owner 2',
                'status' => 1,
            ],
        ];

        foreach ($dogs as $dog) {
            Dog::updateOrCreate(
                ['qr_code' => $dog['qr_code']],
                $dog
            );
        }
    }
}
