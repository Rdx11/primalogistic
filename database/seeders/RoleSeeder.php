<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles based on TMS requirements
        $roles = [
            'superadmin' => 'Full access to all system features including system configuration',
            'admin' => 'Daily operations: manage orders, documents, and drivers',
            'dispatcher' => 'Assign drivers, manage schedules and delivery routes',
            'manajer' => 'Read-only access to monitoring, reports, and KPIs',
            'driver' => 'View assigned orders, update status, upload proof of delivery',
            'klien' => 'Access orders through authenticated customer portal',
        ];

        foreach ($roles as $name => $description) {
            Role::create([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

        $this->command->info('Roles created successfully: ' . implode(', ', array_keys($roles)));
    }
}
