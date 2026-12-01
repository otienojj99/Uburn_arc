<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin — full access
        User::updateOrCreate(
            ['email' => 'superadmin@urbanarch.com'],
            [
                'name'       => 'Super Admin',
                'first_name' => 'Super',
                'last_name'  => 'Admin',
                'phone'      => '+254700000001',
                'password'   => Hash::make('SuperAdmin@2026'),   // 👈 change before prod
                'role'       => 'super_admin',
                'is_active'  => true,
            ]
        );

        $this->command->info('✅ Super Admin seeded');
        $this->command->info('   Email:    superadmin@urbanarch.com');
        $this->command->info('   Password: SuperAdmin@2026');

        // ─── Optional: seed one admin of each lower tier for testing ───
        if ($this->command->confirm('Seed test admins (admin1, admin2)?', false)) {
            User::updateOrCreate(
                ['email' => 'admin1@urbanarch.com'],
                [
                    'name'       => 'Admin One',
                    'first_name' => 'Admin',
                    'last_name'  => 'One',
                    'phone'      => '+254700000002',
                    'password'   => Hash::make('Admin1@2026'),
                    'role'       => 'admin1',
                    'is_active'  => true,
                ]
            );

            User::updateOrCreate(
                ['email' => 'admin2@urbanarch.com'],
                [
                    'name'       => 'Admin Two',
                    'first_name' => 'Admin',
                    'last_name'  => 'Two',
                    'phone'      => '+254700000003',
                    'password'   => Hash::make('Admin2@2026'),
                    'role'       => 'admin2',
                    'is_active'  => true,
                ]
            );

            $this->command->info('✅ Test admins seeded');
            $this->command->info('   admin1@urbanarch.com / Admin1@2026  (full CRUD)');
            $this->command->info('   admin2@urbanarch.com / Admin2@2026  (view only)');
        }
    }
}
