<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Appointment;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Default Admin / Doctor Account
        User::create([
            'name' => 'Dr. Juan Miguel Laxamana',
            'email' => 'admin@medpulse.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Default Patient Account
        $patient = User::create([
            'name' => 'Geneblazo, Bryxbob',
            'email' => 'patient@medpulse.com',
            'role' => 'patient',
            'password' => Hash::make('password123'),
        ]);

        // Sample Appointment Record
        Appointment::create([
            'user_id' => $patient->id,
            'doctor_name' => 'Dr. Juan Miguel Laxamana (General Medicine)',
            'appointment_date' => '2026-12-10',
            'appointment_time' => '10:00:00',
            'reason' => 'Persistent dry cough and mild fever for 2 days.',
            'status' => 'Completed',
            'diagnosis' => 'Acute Upper Respiratory Tract Infection (URTI)',
            'prescription' => 'Paracetamol 500mg every 6 hours; Cetirizine 10mg once at bedtime.',
            'amount' => 500.00,
            'payment_status' => 'Paid',
        ]);
    }
}