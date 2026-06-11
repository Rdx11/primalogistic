<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * 
     * For PRODUCTION: php artisan db:seed --class=ProductionSeeder
     * For DEVELOPMENT: php artisan db:seed
     */
    public function run(): void
    {
        $this->command->warn('⚠️  You are running the DEVELOPMENT seeder with dummy data!');
        $this->command->warn('⚠️  For PRODUCTION, use: php artisan db:seed --class=ProductionSeeder');
        $this->command->newLine();
        
        if (!$this->command->confirm('Do you want to continue with dummy data?', false)) {
            $this->command->info('Seeding cancelled.');
            return;
        }

        $this->command->info('🌱 Starting database seeding...');
        $this->command->newLine();

        // Seed roles and users
        $this->call([
            RoleSeeder::class,
            AdminUserSeeder::class,
            DummyDataSeeder::class,
        ]);

        $this->command->newLine();
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->newLine();
        $this->command->info('🔐 Login Credentials:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['SUPERADMIN', 'superadmin@primalogi.test', 'password'],
                ['ADMIN', 'admin@primalogi.test', 'password'],
                ['DISPATCHER', 'dispatcher@primalogi.test', 'password'],
                ['MANAJER', 'manajer@primalogi.test', 'password'],
                ['DRIVER', 'driver@primalogi.test', 'password'],
                ['KLIEN', 'klien@primalogi.test', 'password'],
            ]
        );
    }
}
