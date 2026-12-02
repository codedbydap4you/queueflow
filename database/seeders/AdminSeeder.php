<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat akun admin awal untuk QueueFlow.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@queueflow.test'],
            [
                'name' => 'Admin QueueFlow',
                'password' => Hash::make('password123'),
            ]
        );
    }
}
