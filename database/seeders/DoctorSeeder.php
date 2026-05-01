<?php
namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $doctors = [
            ['first_name' => 'Maria', 'last_name' => 'Santos', 'specialization' => 'General Physician',
             'qualification' => 'MD', 'email' => 'maria@clinic.com', 'phone' => '09171234567', 'consultation_fee' => 500],
            ['first_name' => 'Jose', 'last_name' => 'Reyes', 'specialization' => 'Cardiologist',
             'qualification' => 'MD, FPCC', 'email' => 'jose@clinic.com', 'phone' => '09182345678', 'consultation_fee' => 1500],
            ['first_name' => 'Ana', 'last_name' => 'Cruz', 'specialization' => 'Dentist',
             'qualification' => 'DMD', 'email' => 'ana@clinic.com', 'phone' => '09193456789', 'consultation_fee' => 800],
        ];

        foreach ($doctors as $data) {
            $doctor = Doctor::create($data);

            // Add schedule: Mon-Fri 8am-5pm
            foreach (['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'] as $day) {
                DoctorSchedule::create([
                    'doctor_id'     => $doctor->id,
                    'day_of_week'   => $day,
                    'start_time'    => '08:00:00',
                    'end_time'      => '17:00:00',
                    'slot_duration' => 30,
                    'is_available'  => true,
                ]);
            }
        }
    }
}