<?php

namespace Database\Seeders;

use App\Models\AdoptionRequest;
use App\Models\Dog;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdoptionRequestSampleSeeder extends Seeder
{
    public function run(): void
    {
        $student = User::where('username', 'student1')->firstOrFail();
        $employee = User::where('username', 'employee1')->firstOrFail();

        $requests = [
            [
                'user' => $student,
                'qr_code' => 'DOG-DEMO-001',
                'applicant_name' => 'Juan Dela Cruz',
                'email' => 'student1@example.test',
                'contact_number' => '0000000002',
                'address' => 'Cebu City',
                'status' => AdoptionRequest::STATUS_PENDING,
                'reason' => 'I can provide a safe home and regular care.',
            ],
            [
                'user' => $employee,
                'qr_code' => 'DOG-DEMO-003',
                'applicant_name' => 'Maria Santos',
                'email' => 'employee1@example.test',
                'contact_number' => '0000000001',
                'address' => 'Cebu City',
                'status' => AdoptionRequest::STATUS_APPROVED,
                'reason' => 'I have a suitable home and experience caring for dogs.',
            ],
            [
                'user' => $student,
                'qr_code' => 'DOG-DEMO-005',
                'applicant_name' => 'Juan Dela Cruz',
                'email' => 'student1@example.test',
                'contact_number' => '0000000002',
                'address' => 'Cebu City',
                'status' => AdoptionRequest::STATUS_REJECTED,
                'reason' => 'I would like to give this dog a loving home.',
            ],
        ];

        foreach ($requests as $sampleRequest) {
            $dog = Dog::where('qr_code', $sampleRequest['qr_code'])->firstOrFail();
            $user = $sampleRequest['user'];

            AdoptionRequest::firstOrCreate(
                [
                    'user_id' => $user->userid,
                    'dog_id' => $dog->id,
                ],
                [
                    'applicant_name' => $sampleRequest['applicant_name'],
                    'email' => $sampleRequest['email'],
                    'contact_number' => $sampleRequest['contact_number'],
                    'address' => $sampleRequest['address'],
                    'reason' => $sampleRequest['reason'],
                    'status' => $sampleRequest['status'],
                ],
            );
        }
    }
}