<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed default Admin
        User::updateOrCreate(
            ['email' => 'admin@mentalguide.com'],
            [
                'name' => 'Administrator Mental Guide',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Seed default Active Doctor
        User::updateOrCreate(
            ['email' => 'dr.budi@mentalguide.com'],
            [
                'name' => 'dr. Budi Setiawan, Sp.KJ',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'doctor',
                'phone_number' => '081234567890',
                'cv_path' => 'doctors/cv/demo_cv.pdf',
                'ktp_path' => 'doctors/ktp/demo_ktp.jpg',
                'str_path' => 'doctors/str/demo_str.pdf',
                'sip_path' => 'doctors/sip/demo_sip.pdf',
                'npwp_tabungan_path' => 'doctors/npwp_tabungan/demo_npwp.pdf',
                'is_active' => true,
            ]
        );

        // Seed default Pending Doctor (Inactive)
        User::updateOrCreate(
            ['email' => 'dr.siti@mentalguide.com'],
            [
                'name' => 'dr. Siti Aminah, Sp.KJ',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'doctor',
                'phone_number' => '089876543210',
                'cv_path' => 'doctors/cv/demo_cv.pdf',
                'ktp_path' => 'doctors/ktp/demo_ktp.jpg',
                'str_path' => 'doctors/str/demo_str.pdf',
                'sip_path' => 'doctors/sip/demo_sip.pdf',
                'npwp_tabungan_path' => 'doctors/npwp_tabungan/demo_npwp.pdf',
                'is_active' => false,
            ]
        );

        $this->call(DoctorScheduleSeeder::class);
    }
}
