<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Building;
use App\Models\Room;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Test Accounts for Demo & Documentation (Section 5.3)
        $admin = User::create([
            'name' => 'Cielo Eunnice Macapallag',
            'email' => 'admin@plmun.edu.ph',
            'password' => Hash::make('password123'),
        ]);

        $custodian = User::create([
            'name' => 'CITCS Lab Custodian',
            'email' => 'custodian@plmun.edu.ph',
            'password' => Hash::make('password123'),
        ]);

        // PLMun Campus Buildings
        $main = Building::create([
            'name' => 'PLMun Main Building',
            'code' => 'MAIN',
            'floors_count' => 4,
            'description' => 'Primary academic and administrative hub housing Registrar, Admissions, and lecture rooms.',
        ]);

        $emerald = Building::create([
            'name' => 'Emerald Hall',
            'code' => 'EMRLD',
            'floors_count' => 3,
            'description' => 'Academic wing for general education, college departments, and student study zones.',
        ]);

        $citcs = Building::create([
            'name' => 'CITCS Tech & Laboratory Wing',
            'code' => 'CITCS',
            'floors_count' => 3,
            'description' => 'Specialized computer laboratories, networking rooms, and IT faculty office.',
        ]);

        // Sample Rooms across PLMun Buildings
        $rooms = [
            [
                'building_id' => $main->id,
                'room_number' => 'M-101',
                'room_name' => 'Office of the University Registrar',
                'floor_level' => 1,
                'room_type' => 'Admin Office',
                'capacity' => 25,
                'has_projector' => false,
                'pc_count' => 12,
                'status' => 'Available',
                'current_activity' => 'Open for Student Transactions',
                'updated_by' => $admin->id,
            ],
            [
                'building_id' => $main->id,
                'room_number' => 'M-204',
                'room_name' => 'Lecture Room 204',
                'floor_level' => 2,
                'room_type' => 'Classroom',
                'capacity' => 45,
                'has_projector' => true,
                'pc_count' => 0,
                'status' => 'Occupied',
                'current_activity' => 'Rizal Life & Works - ACT 2A',
                'updated_by' => $admin->id,
            ],
            [
                'building_id' => $main->id,
                'room_number' => 'M-302',
                'room_name' => 'Lecture Room 302',
                'floor_level' => 3,
                'room_type' => 'Classroom',
                'capacity' => 45,
                'has_projector' => true,
                'pc_count' => 0,
                'status' => 'Available',
                'current_activity' => 'Open for Student Study',
                'updated_by' => $custodian->id,
            ],
            [
                'building_id' => $emerald->id,
                'room_number' => 'E-105',
                'room_name' => 'Emerald Multimedia Hall',
                'floor_level' => 1,
                'room_type' => 'Lecture Hall',
                'capacity' => 80,
                'has_projector' => true,
                'pc_count' => 2,
                'status' => 'Occupied',
                'current_activity' => 'CITCS Department Orientation',
                'updated_by' => $admin->id,
            ],
            [
                'building_id' => $emerald->id,
                'room_number' => 'E-201',
                'room_name' => 'Classroom 201',
                'floor_level' => 2,
                'room_type' => 'Classroom',
                'capacity' => 40,
                'has_projector' => false,
                'pc_count' => 0,
                'status' => 'Available',
                'current_activity' => null,
                'updated_by' => $custodian->id,
            ],
            [
                'building_id' => $citcs->id,
                'room_number' => 'CL-1',
                'room_name' => 'Computer Laboratory 1 (Web & Software)',
                'floor_level' => 2,
                'room_type' => 'Computer Lab',
                'capacity' => 40,
                'has_projector' => true,
                'pc_count' => 40,
                'status' => 'Occupied',
                'current_activity' => 'WEBTEC2 Laboratory - Sir Dionnel Nava',
                'updated_by' => $custodian->id,
            ],
            [
                'building_id' => $citcs->id,
                'room_number' => 'CL-2',
                'room_name' => 'Computer Laboratory 2 (Database & Systems)',
                'floor_level' => 2,
                'room_type' => 'Computer Lab',
                'capacity' => 35,
                'has_projector' => true,
                'pc_count' => 35,
                'status' => 'Available',
                'current_activity' => 'Open Lab Hours',
                'updated_by' => $custodian->id,
            ],
            [
                'building_id' => $citcs->id,
                'room_number' => 'CL-3',
                'room_name' => 'Computer Laboratory 3 (Hardware & Networking)',
                'floor_level' => 3,
                'room_type' => 'Computer Lab',
                'capacity' => 30,
                'has_projector' => true,
                'pc_count' => 30,
                'status' => 'Maintenance',
                'current_activity' => 'Network Switch & OS Re-imaging',
                'updated_by' => $custodian->id,
            ],
        ];

        foreach ($rooms as $room) {
            Room::create($room);
        }
    }
}