<?php
namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'General Check-up',      'category' => 'Consultation', 'price' => 500],
            ['name' => 'Specialist Consultation','category' => 'Consultation', 'price' => 1500],
            ['name' => 'Complete Blood Count',   'category' => 'Lab',          'price' => 350],
            ['name' => 'Urinalysis',             'category' => 'Lab',          'price' => 150],
            ['name' => 'X-Ray (Chest)',          'category' => 'Radiology',    'price' => 800],
            ['name' => 'ECG',                    'category' => 'Cardiology',   'price' => 600],
            ['name' => 'Tooth Cleaning',         'category' => 'Dental',       'price' => 700],
            ['name' => 'Tooth Extraction',       'category' => 'Dental',       'price' => 1000],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}