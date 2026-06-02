<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConsultationSchedule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DoctorScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Dapatkan atau buat Dokter Aktif
        $doctor = User::updateOrCreate(
            ['email' => 'dr.budi@mentalguide.com'],
            [
                'name' => 'dr. Budi Setiawan, Sp.KJ',
                'password' => Hash::make('password'),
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

        // 2. Buat Dummy Pasien (User biasa)
        $patientsData = [
            [
                'name' => 'Rudi Hermawan',
                'email' => 'rudi@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone_number' => '081111111111',
                'is_active' => true,
            ],
            [
                'name' => 'Siska Amelia',
                'email' => 'siska@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone_number' => '082222222222',
                'is_active' => true,
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone_number' => '083333333333',
                'is_active' => true,
            ],
            [
                'name' => 'Mega Lestari',
                'email' => 'mega@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone_number' => '084444444444',
                'is_active' => true,
            ],
            [
                'name' => 'Rina Fitriani',
                'email' => 'rina@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone_number' => '085555555555',
                'is_active' => true,
            ],
        ];

        $patients = [];
        foreach ($patientsData as $pData) {
            $patients[] = User::updateOrCreate(
                ['email' => $pData['email']],
                $pData
            );
        }

        // Hapus jadwal lama dokter ini agar bersih saat re-seeding
        ConsultationSchedule::where('doctor_id', $doctor->id)->delete();

        // 3. Buat Jadwal Konsultasi (Schedules)
        $today = Carbon::today();
        $schedules = [];

        // Jadwal Hari Ini (Today)
        // 09:00 - 10:00 (Booked by Rudi)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => $patients[0]->id,
            'date' => $today->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'price' => 75000,
            'status' => 'booked',
            'created_at' => now()->subDays(2),
            'updated_at' => now()->subDays(2),
        ];

        // 10:30 - 11:30 (Booked by Siska)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => $patients[1]->id,
            'date' => $today->toDateString(),
            'start_time' => '10:30:00',
            'end_time' => '11:30:00',
            'price' => 75000,
            'status' => 'booked',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ];

        // 13:00 - 14:00 (Available / Tersedia)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => null,
            'date' => $today->toDateString(),
            'start_time' => '13:00:00',
            'end_time' => '14:00:00',
            'price' => 75000,
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // 15:30 - 16:30 (Available / Tersedia)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => null,
            'date' => $today->toDateString(),
            'start_time' => '15:30:00',
            'end_time' => '16:30:00',
            'price' => 75000,
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Jadwal Besok (Tomorrow)
        $tomorrow = Carbon::tomorrow();
        // 09:00 - 10:00 (Booked by Andi)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => $patients[2]->id,
            'date' => $tomorrow->toDateString(),
            'start_time' => '09:00:00',
            'end_time' => '10:00:00',
            'price' => 80000,
            'status' => 'booked',
            'created_at' => now()->subDays(1),
            'updated_at' => now()->subDays(1),
        ];

        // 11:00 - 12:00 (Available)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => null,
            'date' => $tomorrow->toDateString(),
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'price' => 80000,
            'status' => 'available',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // 14:00 - 15:00 (Booked by Mega)
        $schedules[] = [
            'doctor_id' => $doctor->id,
            'patient_id' => $patients[3]->id,
            'date' => $tomorrow->toDateString(),
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'price' => 80000,
            'status' => 'booked',
            'created_at' => now(),
            'updated_at' => now(),
        ];

        // Jadwal Hari-hari lainnya di bulan ini untuk variasi kalender
        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // Sebarkan jadwal di tanggal-tanggal lain
        $otherDays = [
            5 => ['time' => '08:00:00', 'status' => 'booked', 'patient_idx' => 4],
            10 => ['time' => '10:00:00', 'status' => 'booked', 'patient_idx' => 0],
            12 => ['time' => '13:00:00', 'status' => 'available', 'patient_idx' => null],
            15 => ['time' => '16:00:00', 'status' => 'booked', 'patient_idx' => 1],
            18 => ['time' => '09:00:00', 'status' => 'available', 'patient_idx' => null],
            22 => ['time' => '11:00:00', 'status' => 'booked', 'patient_idx' => 2],
            25 => ['time' => '14:00:00', 'status' => 'available', 'patient_idx' => null],
            28 => ['time' => '15:00:00', 'status' => 'booked', 'patient_idx' => 3],
        ];

        foreach ($otherDays as $day => $info) {
            $date = Carbon::create($currentYear, $currentMonth, $day);
            // Jangan over-write hari ini atau besok yang sudah diset di atas
            if ($date->toDateString() === $today->toDateString() || $date->toDateString() === $tomorrow->toDateString()) {
                continue;
            }

            $schedules[] = [
                'doctor_id' => $doctor->id,
                'patient_id' => $info['patient_idx'] !== null ? $patients[$info['patient_idx']]->id : null,
                'date' => $date->toDateString(),
                'start_time' => $info['time'],
                'end_time' => Carbon::createFromTimeString($info['time'])->addHour()->toTimeString(),
                'price' => 75000,
                'status' => $info['status'],
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ];
        }

        // Simpan semua jadwal
        foreach ($schedules as $sched) {
            ConsultationSchedule::create($sched);
        }
    }
}
