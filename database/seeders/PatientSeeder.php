<?php
namespace Database\Seeders;

use App\Models\Patient;
use Illuminate\Database\Seeder;

class PatientSeeder extends Seeder
{
    public function run(): void
    {
        $patients = [
            ['first_name' => 'Juan', 'last_name' => 'Dela Cruz', 'date_of_birth' => '1990-05-15',
             'gender' => 'Male', 'phone' => '09101111111', 'email' => 'juan@email.com',
             'blood_type' => 'O+', 'emergency_contact_name' => 'Maria Dela Cruz',
             'emergency_contact_phone' => '09102222222', 'emergency_contact_relation' => 'Spouse'],
            ['first_name' => 'Luisa', 'last_name' => 'Gomez', 'date_of_birth' => '1985-09-22',
             'gender' => 'Female', 'phone' => '09103333333', 'email' => 'luisa@email.com',
             'blood_type' => 'A+', 'emergency_contact_name' => 'Carlos Gomez',
             'emergency_contact_phone' => '09104444444', 'emergency_contact_relation' => 'Brother'],
        ];

        foreach ($patients as $patient) {
            Patient::create($patient);
        }
    }
}