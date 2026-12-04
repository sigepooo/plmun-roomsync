<?php

namespace Database\Seeders;

use App\Models\AuthorizedReserver;
use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Staff Accounts (Admin & Custodian)
        User::updateOrCreate(
            ['email' => 'admin@plmun.edu.ph'],
            [
                'name' => 'Cielo Eunnice Macapallag',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'custodian@plmun.edu.ph'],
            [
                'name' => 'PLMun Lab Custodian',
                'password' => Hash::make('password'),
                'role' => 'custodian',
            ]
        );

        // 2. Buildings
        $citcs = Building::updateOrCreate(
            ['code' => 'CITCS'],
            ['name' => 'CITCS Computer Laboratory Building', 'description' => 'College of Information Technology and Computer Studies']
        );

        $main = Building::updateOrCreate(
            ['code' => 'MAIN'],
            ['name' => 'PLMun Main Academic Building', 'description' => 'General Lecture Rooms and Faculty Offices']
        );

        $emrld = Building::updateOrCreate(
            ['code' => 'EMRLD'],
            ['name' => 'Emerald Hall', 'description' => 'Multimedia Rooms and Seminar Halls']
        );

        // 3. Rooms
        Room::updateOrCreate(
            ['room_number' => 'CL-1'],
            [
                'building_id' => $citcs->id,
                'room_name' => 'Computer Laboratory 1 (Web & Software)',
                'floor' => '2nd Floor',
                'capacity' => 45,
                'computer_count' => 40,
                'has_projector' => true,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'CL-2'],
            [
                'building_id' => $citcs->id,
                'room_name' => 'Computer Laboratory 2 (Networking & Hardware)',
                'floor' => '2nd Floor',
                'capacity' => 45,
                'computer_count' => 40,
                'has_projector' => true,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'M-204'],
            [
                'building_id' => $main->id,
                'room_name' => 'Lecture Room 204',
                'floor' => '2nd Floor',
                'capacity' => 50,
                'computer_count' => 0,
                'has_projector' => true,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'M-301'],
            [
                'building_id' => $main->id,
                'room_name' => 'Lecture Room 301',
                'floor' => '3rd Floor',
                'capacity' => 50,
                'computer_count' => 0,
                'has_projector' => false,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'E-105'],
            [
                'building_id' => $emrld->id,
                'room_name' => 'Emerald Multimedia Hall',
                'floor' => '1st Floor',
                'capacity' => 80,
                'computer_count' => 1,
                'has_projector' => true,
                'status' => 'Maintenance',
                'current_activity' => 'Projector & AC servicing',
            ]
        );

        // 4. Authorized Reservers (Professors & Class Reps)
        AuthorizedReserver::updateOrCreate(
            ['id_number' => 'FAC-2026-001'],
            [
                'full_name' => 'Prof. Maria Santos',
                'role_title' => 'Professor / Instructor',
                'section_or_dept' => 'CITCS Faculty',
                'pin_code' => '8888',
                'is_active' => true,
            ]
        );

        AuthorizedReserver::updateOrCreate(
            ['id_number' => '2024-00101'],
            [
                'full_name' => 'Cielo Eunnice Macapallag',
                'role_title' => 'Class Representative',
                'section_or_dept' => 'ACT 2A',
                'pin_code' => '2026',
                'is_active' => true,
            ]
        );

        AuthorizedReserver::updateOrCreate(
            ['id_number' => '2024-00102'],
            [
                'full_name' => 'Francesca Mae Aminoso',
                'role_title' => 'Assistant Class Rep',
                'section_or_dept' => 'ACT 2A',
                'pin_code' => '1234',
                'is_active' => true,
            ]
        );
    }
}