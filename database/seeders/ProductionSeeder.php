<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProductionSeeder extends Seeder
{
    /**
     * Run the database seeds for PRODUCTION environment.
     * Creates only the essential Super Admin account.
     */
    public function run(): void
    {
        $this->command->info('🚀 Production Database Seeding...');
        $this->command->newLine();

        // Create all roles
        $this->createRoles();

        // Create Super Admin
        $this->createSuperAdmin();

        $this->command->newLine();
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('✅ Production seeding completed successfully!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->newLine();
    }

    private function createRoles(): void
    {
        $this->command->info('🔐 Creating roles...');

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

        $this->command->info('   ✓ 6 roles created');
        $this->command->newLine();
    }

    private function createSuperAdmin(): void
    {
        $this->command->info('👤 Creating Super Admin account...');

        $superadmin = User::firstOrCreate(
            ['email' => 'superadmin@primalogistic.com'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('Primalogi@2025'),
                'phone' => '+62-856-4636-1990',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (!$superadmin->hasRole(UserRole::SUPERADMIN->value)) {
            $superadmin->assignRole(UserRole::SUPERADMIN->value);
        }

        $this->command->newLine();
        $this->command->table(
            ['Field', 'Value'],
            [
                ['Name', $superadmin->name],
                ['Email', 'superadmin@primalogistic.com'],
                ['Password', 'Primalogi@2025'],
                ['Phone', $superadmin->phone],
                ['Role', 'SUPERADMIN'],
                ['Status', 'Active'],
            ]
        );
    }
}
