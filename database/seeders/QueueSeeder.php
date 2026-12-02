<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Queue;
use Illuminate\Database\Seeder;

class QueueSeeder extends Seeder
{
    /**
     * Mengisi data contoh antrian pasien rumah sakit.
     */
    public function run(): void
    {
        if (Queue::count() > 0) {
            return;
        }

        $admin = Admin::where('email', 'admin@queueflow.test')->first();
        $adminId = $admin ? $admin->id : null;

        $patients = [
            ['queue_number' => 'A-001', 'patient_name' => 'Budi Santoso', 'status' => 'passed', 'admin_id' => $adminId],
            ['queue_number' => 'A-002', 'patient_name' => 'Siti Aminah', 'status' => 'called', 'admin_id' => $adminId],
            ['queue_number' => 'A-003', 'patient_name' => 'Ahmad Fauzi', 'status' => 'waiting', 'admin_id' => null],
            ['queue_number' => 'A-004', 'patient_name' => 'Dewi Lestari', 'status' => 'waiting', 'admin_id' => null],
            ['queue_number' => 'A-005', 'patient_name' => 'Rizky Pratama', 'status' => 'waiting', 'admin_id' => null],
            ['queue_number' => 'A-006', 'patient_name' => 'Nurul Hidayah', 'status' => 'waiting', 'admin_id' => null],
            ['queue_number' => 'A-007', 'patient_name' => 'Hendra Wijaya', 'status' => 'waiting', 'admin_id' => null],
            ['queue_number' => 'A-008', 'patient_name' => 'Putri Maharani', 'status' => 'waiting', 'admin_id' => null],
        ];

        foreach ($patients as $patient) {
            Queue::create($patient);
        }
    }
}
