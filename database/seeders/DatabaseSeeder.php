<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Staff Accounts (Admin & Custodian)
        $adminData = [
            'name' => 'Cielo Eunnice Macapallag',
            'password' => Hash::make('password'),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $adminData['role'] = 'admin';
        }
        User::updateOrCreate(['email' => 'admin@plmun.edu.ph'], $adminData);

        $custodianData = [
            'name' => 'PLMun Lab Custodian',
            'password' => Hash::make('password'),
        ];
        if (Schema::hasColumn('users', 'role')) {
            $custodianData['role'] = 'custodian';
        }
        User::updateOrCreate(['email' => 'custodian@plmun.edu.ph'], $custodianData);

        // 2. Buildings (Auto-detects column names safely)
        $codeCol = Schema::hasColumn('buildings', 'building_code') ? 'building_code' : 'code';
        $hasDesc = Schema::hasColumn('buildings', 'description');

        $citcs = Building::updateOrCreate(
            [$codeCol => 'CITCS'],
            array_filter([
                'name' => 'CITCS Computer Laboratory Building',
                'description' => $hasDesc ? 'College of Information Technology and Computer Studies' : null,
            ])
        );

        $main = Building::updateOrCreate(
            [$codeCol => 'MAIN'],
            array_filter([
                'name' => 'PLMun Main Academic Building',
                'description' => $hasDesc ? 'General Lecture Rooms and Faculty Offices' : null,
            ])
        );

        $emrld = Building::updateOrCreate(
            [$codeCol => 'EMRLD'],
            array_filter([
                'name' => 'Emerald Hall',
                'description' => $hasDesc ? 'Multimedia Rooms and Seminar Halls' : null,
            ])
        );

        // 3. Rooms (Exact columns from your create_rooms_table migration)
        Room::updateOrCreate(
            ['room_number' => 'CL-1'],
            [
                'building_id' => $citcs->id,
                'room_name' => 'Computer Laboratory 1 (Web & Software)',
                'floor_level' => 2,
                'room_type' => 'Computer Lab',
                'capacity' => 45,
                'has_projector' => true,
                'pc_count' => 40,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'CL-2'],
            [
                'building_id' => $citcs->id,
                'room_name' => 'Computer Laboratory 2 (Networking & Hardware)',
                'floor_level' => 2,
                'room_type' => 'Computer Lab',
                'capacity' => 45,
                'has_projector' => true,
                'pc_count' => 40,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'M-204'],
            [
                'building_id' => $main->id,
                'room_name' => 'Lecture Room 204',
                'floor_level' => 2,
                'room_type' => 'Classroom',
                'capacity' => 50,
                'has_projector' => true,
                'pc_count' => 0,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'M-301'],
            [
                'building_id' => $main->id,
                'room_name' => 'Lecture Room 301',
                'floor_level' => 3,
                'room_type' => 'Classroom',
                'capacity' => 50,
                'has_projector' => false,
                'pc_count' => 0,
                'status' => 'Available',
            ]
        );

        Room::updateOrCreate(
            ['room_number' => 'E-105'],
            [
                'building_id' => $emrld->id,
                'room_name' => 'Emerald Multimedia Hall',
                'floor_level' => 1,
                'room_type' => 'Lecture Hall',
                'capacity' => 80,
                'has_projector' => true,
                'pc_count' => 1,
                'status' => 'Maintenance',
                'current_activity' => 'Projector & AC servicing',
            ]
        );

        // 4. Authorized Reservers / Faculty PINs (If table exists)
        if (Schema::hasTable('authorized_reservers')) {
            DB::table('authorized_reservers')->updateOrInsert(
                ['pin_code' => '8888'],
                array_filter([
                    'id_number' => Schema::hasColumn('authorized_reservers', 'id_number') ? 'FAC-2026-001' : null,
                    'full_name' => Schema::hasColumn('authorized_reservers', 'full_name') ? 'Prof. Maria Santos' : null,
                    'name' => Schema::hasColumn('authorized_reservers', 'name') ? 'Prof. Maria Santos' : null,
                    'role_title' => Schema::hasColumn('authorized_reservers', 'role_title') ? 'Professor / Instructor' : null,
                    'section_or_dept' => Schema::hasColumn('authorized_reservers', 'section_or_dept') ? 'CITCS Faculty' : null,
                    'is_active' => Schema::hasColumn('authorized_reservers', 'is_active') ? true : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], fn ($v) => !is_null($v))
            );

            DB::table('authorized_reservers')->updateOrInsert(
                ['pin_code' => '2026'],
                array_filter([
                    'id_number' => Schema::hasColumn('authorized_reservers', 'id_number') ? '2024-00101' : null,
                    'full_name' => Schema::hasColumn('authorized_reservers', 'full_name') ? 'Cielo Eunnice Macapallag' : null,
                    'name' => Schema::hasColumn('authorized_reservers', 'name') ? 'Cielo Eunnice Macapallag' : null,
                    'role_title' => Schema::hasColumn('authorized_reservers', 'role_title') ? 'Class Representative' : null,
                    'section_or_dept' => Schema::hasColumn('authorized_reservers', 'section_or_dept') ? 'ACT 2A' : null,
                    'is_active' => Schema::hasColumn('authorized_reservers', 'is_active') ? true : null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ], fn ($v) => !is_null($v))
            );
        }
    }
}