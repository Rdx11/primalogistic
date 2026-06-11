<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if they don't exist
        $roles = [
            UserRole::SUPERADMIN->value,
            UserRole::ADMIN->value,
            UserRole::DISPATCHER->value,
            UserRole::MANAJER->value,
            UserRole::DRIVER->value,
            UserRole::KLIEN->value,
        ];

        foreach ($roles as $roleName) {
            Role::firstOrCreate(
                ['name' => $roleName, 'guard_name' => 'web']
            );
        }

        $this->command->info('🔐 Creating users for all 6 roles...');
        $this->command->newLine();

        // 1. Create Super Admin user
        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@primalogi.test'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'phone' => '0812-1111-1111',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$superadmin->hasRole(UserRole::SUPERADMIN->value)) {
            $superadmin->assignRole(UserRole::SUPERADMIN->value);
        }

        $this->command->info('✅ SUPERADMIN created:');
        $this->command->info('   Name: ' . $superadmin->name);
        $this->command->info('   Email: superadmin@primalogi.test');
        $this->command->info('   Password: password');
        $this->command->newLine();

        // 2. Create Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@primalogi.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'phone' => '0812-2222-2222',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$admin->hasRole(UserRole::ADMIN->value)) {
            $admin->assignRole(UserRole::ADMIN->value);
        }

        $this->command->info('✅ ADMIN created:');
        $this->command->info('   Name: ' . $admin->name);
        $this->command->info('   Email: admin@primalogi.test');
        $this->command->info('   Password: password');
        $this->command->newLine();

        // 3. Create Dispatcher user
        $dispatcher = User::firstOrCreate(
            ['email' => 'dispatcher@primalogi.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'phone' => '0812-3333-3333',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$dispatcher->hasRole(UserRole::DISPATCHER->value)) {
            $dispatcher->assignRole(UserRole::DISPATCHER->value);
        }

        $this->command->info('✅ DISPATCHER created:');
        $this->command->info('   Name: ' . $dispatcher->name);
        $this->command->info('   Email: dispatcher@primalogi.test');
        $this->command->info('   Password: password');
        $this->command->newLine();

        // 4. Create Manager user
        $manager = User::firstOrCreate(
            ['email' => 'manajer@primalogi.test'],
            [
                'name' => 'Siti Rahayu',
                'password' => Hash::make('password'),
                'phone' => '0812-4444-4444',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$manager->hasRole(UserRole::MANAJER->value)) {
            $manager->assignRole(UserRole::MANAJER->value);
        }

        $this->command->info('✅ MANAJER created:');
        $this->command->info('   Name: ' . $manager->name);
        $this->command->info('   Email: manajer@primalogi.test');
        $this->command->info('   Password: password');
        $this->command->newLine();

        // 5. Create Driver user with Driver profile
        $driverUser = User::firstOrCreate(
            ['email' => 'driver@primalogi.test'],
            [
                'name' => 'Ahmad Hidayat',
                'password' => Hash::make('password'),
                'phone' => '0812-5555-5555',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$driverUser->hasRole(UserRole::DRIVER->value)) {
            $driverUser->assignRole(UserRole::DRIVER->value);
        }

        // Create Driver profile if not exists
        if (!$driverUser->driver) {
            \App\Models\Driver::create([
                'user_id' => $driverUser->id,
                'license_number' => 'SIM-2024-001',
                'license_expiry' => now()->addYears(5),
            ]);
        }

        $this->command->info('✅ DRIVER created:');
        $this->command->info('   Name: ' . $driverUser->name);
        $this->command->info('   Email: driver@primalogi.test');
        $this->command->info('   Password: password');
        $this->command->info('   License: SIM-2024-001');
        $this->command->newLine();

        // 6. Create Client user (customer portal user)
        $clientUser = User::firstOrCreate(
            ['email' => 'klien@primalogi.test'],
            [
                'name' => 'Dewi Kusuma',
                'password' => Hash::make('password'),
                'phone' => '0812-6666-6666',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$clientUser->hasRole(UserRole::KLIEN->value)) {
            $clientUser->assignRole(UserRole::KLIEN->value);
        }

        // Create sample Client company (not directly linked to user, but can be associated via orders)
        $sampleClient = \App\Models\Client::firstOrCreate(
            ['email' => 'info@majujaya.com'],
            [
                'company_name' => 'PT Maju Jaya Sejahtera',
                'contact_person' => 'Dewi Kusuma',
                'phone' => '0812-6666-6666',
                'address' => 'Jl. Industri Raya No. 45, Surabaya',
                'is_active' => true,
            ]
        );

        $this->command->info('✅ KLIEN created:');
        $this->command->info('   Name: ' . $clientUser->name);
        $this->command->info('   Email: klien@primalogi.test');
        $this->command->info('   Password: password');
        $this->command->info('   Sample Company: PT Maju Jaya Sejahtera');
        $this->command->newLine();

        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('🎉 All 6 users created successfully!');
        $this->command->info('📝 Default password for all users: password');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->newLine();
        $this->command->info('📋 Login Credentials Summary:');
        $this->command->table(
            ['Role', 'Email', 'Password', 'Name'],
            [
                ['SUPERADMIN', 'superadmin@primalogi.test', 'password', 'Super Administrator'],
                ['ADMIN', 'admin@primalogi.test', 'password', 'Administrator'],
                ['DISPATCHER', 'dispatcher@primalogi.test', 'password', 'Budi Santoso'],
                ['MANAJER', 'manajer@primalogi.test', 'password', 'Siti Rahayu'],
                ['DRIVER', 'driver@primalogi.test', 'password', 'Ahmad Hidayat'],
                ['KLIEN', 'klien@primalogi.test', 'password', 'Dewi Kusuma'],
            ]
        );
    }
}
