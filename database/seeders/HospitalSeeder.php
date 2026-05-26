<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        $h1 = \App\Models\Hospital::create([
            'name'             => 'LPU University Health Centre',
            'type'             => 'On-Campus Clinic',
            'location'         => 'Lovely Professional University, Phagwara',
            'latitude'         => 31.255,
            'longitude'        => 75.705,
            'emergency_status' => true,
            'beds'             => 20,
            'services'         => json_encode(['First Aid', 'General Consultation', 'Basic Treatment', 'Referral Service']),
        ]);

        $h2 = \App\Models\Hospital::create([
            'name'             => 'City Central General',
            'type'             => 'Public',
            'location'         => 'Downtown',
            'latitude'         => 31.265,
            'longitude'        => 75.715,
            'emergency_status' => true,
            'beds'             => 45,
            'services'         => json_encode(['ICU', 'Emergency', 'Surgery', 'Cardiology']),
        ]);

        $h3 = \App\Models\Hospital::create([
            'name'             => 'Apollo Health Hub',
            'type'             => 'Multi-Specialty',
            'location'         => 'North District',
            'latitude'         => 31.280,
            'longitude'        => 75.720,
            'emergency_status' => true,
            'beds'             => 80,
            'services'         => json_encode(['Neurology', 'Orthopedics', 'Pediatrics', 'Oncology']),
        ]);

        $h4 = \App\Models\Hospital::create([
            'name'             => 'Green Valley Clinic',
            'type'             => 'Clinic',
            'location'         => 'East Suburb',
            'latitude'         => 31.250,
            'longitude'        => 75.730,
            'emergency_status' => false,
            'beds'             => 5,
            'services'         => json_encode(['General Practice', 'Pharmacy']),
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. Sarah Wilson',
            'specialization' => 'Cardiology',
            'hospital_id'    => $h2->id,
            'availability'   => 'Mon-Fri',
            'rating'         => 4.9,
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. Michael Chen',
            'specialization' => 'Neurology',
            'hospital_id'    => $h3->id,
            'availability'   => 'Tue-Sat',
            'rating'         => 4.8,
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. Elena Rodriguez',
            'specialization' => 'Pediatrics',
            'hospital_id'    => $h3->id,
            'availability'   => 'Mon-Thu',
            'rating'         => 4.7,
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. James Thorne',
            'specialization' => 'Orthopedics',
            'hospital_id'    => $h2->id,
            'availability'   => 'Wed-Sun',
            'rating'         => 4.9,
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. Robert Vance',
            'specialization' => 'Oncology',
            'hospital_id'    => $h3->id,
            'availability'   => 'Mon-Fri',
            'rating'         => 4.9,
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. Sophia Davis',
            'specialization' => 'Dermatology',
            'hospital_id'    => $h1->id,
            'availability'   => 'Tue-Sat',
            'rating'         => 4.7,
        ]);

        \App\Models\Doctor::create([
            'name'           => 'Dr. David Miller',
            'specialization' => 'Ophthalmology',
            'hospital_id'    => $h3->id,
            'availability'   => 'Mon-Wed',
            'rating'         => 4.8,
        ]);
    }
}
