<?php

namespace Database\Seeders;

use App\Enums\DocumentType;
use App\Enums\DriverStatus;
use App\Enums\OrderStatus;
use App\Enums\VehicleStatus;
use App\Enums\VehicleType;
use App\Models\Carrier;
use App\Models\Client;
use App\Models\Document;
use App\Models\Driver;
use App\Models\MaterialType;
use App\Models\Order;
use App\Models\OrderAssignment;
use App\Models\TrackingLog;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('🚀 Starting dummy data seeding...');

        // 1. Create Clients
        $this->command->info('📦 Creating clients...');
        $clients = $this->createClients();
        
        // 2. Create Material Types
        $this->command->info('🧱 Creating material types...');
        $materialTypes = $this->createMaterialTypes();
        
        // 3. Create Carriers
        $this->command->info('🚚 Creating carriers...');
        $carriers = $this->createCarriers();
        
        // 4. Create Drivers with Users
        $this->command->info('👨‍✈️ Creating drivers...');
        $drivers = $this->createDrivers();
        
        // 5. Create Vehicles
        $this->command->info('🚛 Creating vehicles...');
        $vehicles = $this->createVehicles($carriers);
        
        // 6. Create Orders with various statuses
        $this->command->info('📋 Creating orders...');
        $orders = $this->createOrders($clients, $materialTypes);
        
        // 7. Create Order Assignments
        $this->command->info('🔗 Creating order assignments...');
        $this->createOrderAssignments($orders, $drivers, $vehicles);
        
        // 8. Create Tracking Logs
        $this->command->info('📍 Creating tracking logs...');
        $this->createTrackingLogs($orders);
        
        // 9. Create Documents
        $this->command->info('📄 Creating documents...');
        $this->createDocuments($orders);

        $this->command->newLine();
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->command->info('✅ Dummy data seeding completed!');
        $this->command->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        
        $this->displaySummary($clients, $materialTypes, $carriers, $drivers, $vehicles, $orders);
    }

    private function createClients(): array
    {
        $clients = [
            [
                'company_name' => 'PT Maju Jaya Sejahtera',
                'contact_person' => 'Dewi Kusuma',
                'phone' => '0812-6666-6666',
                'email' => 'info@majujaya.com',
                'address' => 'Jl. Industri Raya No. 45, Surabaya',
                'is_active' => true,
            ],
            [
                'company_name' => 'CV Berkah Konstruksi',
                'contact_person' => 'Budi Santoso',
                'phone' => '0813-7777-7777',
                'email' => 'admin@berkahkonstruksi.com',
                'address' => 'Jl. Raya Gresik No. 123, Gresik',
                'is_active' => true,
            ],
            [
                'company_name' => 'PT Sinar Abadi',
                'contact_person' => 'Siti Aminah',
                'phone' => '0821-8888-8888',
                'email' => 'cs@sinarabadi.co.id',
                'address' => 'Jl. Ahmad Yani No. 89, Sidoarjo',
                'is_active' => true,
            ],
            [
                'company_name' => 'UD Harapan Makmur',
                'contact_person' => 'Joko Widodo',
                'phone' => '0822-9999-9999',
                'email' => 'joko@harapanmakmur.com',
                'address' => 'Jl. Diponegoro No. 56, Mojokerto',
                'is_active' => true,
            ],
            [
                'company_name' => 'PT Mandiri Sejahtera',
                'contact_person' => 'Rina Wati',
                'phone' => '0823-1111-1111',
                'email' => 'contact@mandirisejahtera.com',
                'address' => 'Jl. Pahlawan No. 78, Surabaya',
                'is_active' => true,
            ],
        ];

        $createdClients = [];
        foreach ($clients as $client) {
            $createdClients[] = Client::create($client);
        }

        return $createdClients;
    }

    private function createMaterialTypes(): array
    {
        $materialTypes = [
            ['name' => 'Semen Portland', 'unit' => 'Sak', 'is_active' => true],
            ['name' => 'Pasir Beton', 'unit' => 'M³', 'is_active' => true],
            ['name' => 'Batu Split', 'unit' => 'M³', 'is_active' => true],
            ['name' => 'Besi Beton', 'unit' => 'Kg', 'is_active' => true],
            ['name' => 'Bata Merah', 'unit' => 'Buah', 'is_active' => true],
            ['name' => 'Keramik Lantai', 'unit' => 'Dus', 'is_active' => true],
            ['name' => 'Cat Tembok', 'unit' => 'Kaleng', 'is_active' => true],
            ['name' => 'Genteng', 'unit' => 'Buah', 'is_active' => true],
        ];

        $createdMaterialTypes = [];
        foreach ($materialTypes as $materialType) {
            $createdMaterialTypes[] = MaterialType::create($materialType);
        }

        return $createdMaterialTypes;
    }

    private function createCarriers(): array
    {
        $carriers = [
            [
                'name' => 'Prima Transport Mandiri',
                'contact_person' => 'Agus Susanto',
                'phone' => '0812-3333-3333',
                'email' => 'info@primatransport.com',
                'address' => 'Jl. Raya Waru No. 234, Surabaya',
                'is_active' => true,
            ],
            [
                'name' => 'CV Logistik Jaya',
                'contact_person' => 'Hendra Wijaya',
                'phone' => '0813-4444-4444',
                'email' => 'cs@logistikjaya.co.id',
                'address' => 'Jl. Margomulyo No. 145, Surabaya',
                'is_active' => true,
            ],
            [
                'name' => 'PT Angkutan Sejahtera',
                'contact_person' => 'Yuni Astuti',
                'phone' => '0821-5555-5555',
                'email' => 'admin@angkutansejahtera.com',
                'address' => 'Jl. Rungkut Industri No. 67, Surabaya',
                'is_active' => true,
            ],
        ];

        $createdCarriers = [];
        foreach ($carriers as $carrier) {
            $createdCarriers[] = Carrier::create($carrier);
        }

        return $createdCarriers;
    }

    private function createDrivers(): array
    {
        $driversData = [
            // Skip SIM-2024-001 karena sudah dibuat di AdminUserSeeder
            ['name' => 'Bambang Suryanto', 'phone' => '0813-6666-6666', 'email' => 'bambang.driver@primalogi.test', 'license' => 'SIM-2024-002'],
            ['name' => 'Candra Pratama', 'phone' => '0821-7777-7777', 'email' => 'candra.driver@primalogi.test', 'license' => 'SIM-2024-003'],
            ['name' => 'Dedi Kurniawan', 'phone' => '0822-8888-8888', 'email' => 'dedi.driver@primalogi.test', 'license' => 'SIM-2024-004'],
            ['name' => 'Eko Prasetyo', 'phone' => '0823-9999-9999', 'email' => 'eko.driver@primalogi.test', 'license' => 'SIM-2024-005'],
            ['name' => 'Fajar Ramadhan', 'phone' => '0824-1010-1010', 'email' => 'fajar.driver@primalogi.test', 'license' => 'SIM-2024-006'],
        ];

        // Get existing driver from AdminUserSeeder
        $existingDriver = Driver::where('license_number', 'SIM-2024-001')->first();
        $drivers = $existingDriver ? [$existingDriver] : [];

        foreach ($driversData as $driverData) {
            // Create user for driver
            $user = User::create([
                'name' => $driverData['name'],
                'email' => $driverData['email'],
                'password' => Hash::make('password'),
                'phone' => $driverData['phone'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);

            $user->assignRole('driver');

            // Create driver profile
            $driver = Driver::create([
                'user_id' => $user->id,
                'license_number' => $driverData['license'],
                'license_expiry' => now()->addYears(5),
            ]);

            $drivers[] = $driver;
        }

        return $drivers;
    }

    private function createVehicles(array $carriers): array
    {
        $vehiclesData = [
            ['plate' => 'L 1234 AB', 'type' => VehicleType::TRUCK, 'capacity' => 3000, 'notes' => 'Mitsubishi Colt Diesel 2020'],
            ['plate' => 'L 5678 CD', 'type' => VehicleType::TRUCK, 'capacity' => 8000, 'notes' => 'Mitsubishi Fuso 2021'],
            ['plate' => 'L 9012 EF', 'type' => VehicleType::TRUCK, 'capacity' => 2000, 'notes' => 'Isuzu Elf 2019'],
            ['plate' => 'L 3456 GH', 'type' => VehicleType::TRUCK, 'capacity' => 4000, 'notes' => 'Hino Dutro 2022'],
            ['plate' => 'L 7890 IJ', 'type' => VehicleType::PICKUP, 'capacity' => 1500, 'notes' => 'Toyota Hilux 2021'],
            ['plate' => 'L 1357 KL', 'type' => VehicleType::PICKUP, 'capacity' => 1000, 'notes' => 'Daihatsu Gran Max 2020'],
        ];

        $vehicles = [];
        foreach ($vehiclesData as $vehicleData) {
            $vehicle = Vehicle::create([
                'plate_number' => $vehicleData['plate'],
                'type' => $vehicleData['type'],
                'capacity_kg' => $vehicleData['capacity'],
                'status' => VehicleStatus::AVAILABLE,
                'notes' => $vehicleData['notes'],
            ]);

            $vehicles[] = $vehicle;
        }

        return $vehicles;
    }

    private function createOrders(array $clients, array $materialTypes): array
    {
        $orders = [];
        $statuses = [
            OrderStatus::PENDING,
            OrderStatus::CONFIRMED,
            OrderStatus::ASSIGNED,
            OrderStatus::ON_DELIVERY,
            OrderStatus::DELIVERED,
            OrderStatus::CANCELLED,
        ];

        $routes = [
            ['from' => 'Jl. Raya Waru No. 100, Surabaya', 'to' => 'Jl. Ahmad Yani No. 50, Sidoarjo', 'weight' => 2500],
            ['from' => 'Jl. Margomulyo No. 200, Surabaya', 'to' => 'Jl. Diponegoro No. 75, Gresik', 'weight' => 5000],
            ['from' => 'Jl. Rungkut No. 150, Surabaya', 'to' => 'Jl. Pahlawan No. 120, Mojokerto', 'weight' => 3500],
            ['from' => 'Jl. Basuki Rahmat No. 80, Surabaya', 'to' => 'Jl. Veteran No. 45, Sidoarjo', 'weight' => 4000],
            ['from' => 'Jl. Darmo No. 90, Surabaya', 'to' => 'Jl. Raya Gresik No. 200, Gresik', 'weight' => 6000],
            ['from' => 'Jl. HR Muhammad No. 110, Surabaya', 'to' => 'Jl. Mojopahit No. 65, Mojokerto', 'weight' => 2800],
            ['from' => 'Jl. Raya Kalirungkut No. 125, Surabaya', 'to' => 'Jl. Industri No. 88, Sidoarjo', 'weight' => 7500],
            ['from' => 'Jl. Kedung Cowek No. 95, Surabaya', 'to' => 'Jl. Raya Cerme No. 150, Gresik', 'weight' => 4500],
        ];

        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
        $createdBy = $admin ? $admin->id : 1;

        foreach ($routes as $index => $route) {
            $status = $statuses[$index % count($statuses)];
            $scheduledDate = now()->addDays($index - 3);
            
            $orderData = [
                'order_code' => $this->generateOrderCode(),
                'client_id' => $clients[$index % count($clients)]->id,
                'material_type_id' => $materialTypes[$index % count($materialTypes)]->id,
                'origin_address' => $route['from'],
                'destination_address' => $route['to'],
                'weight_kg' => $route['weight'],
                'scheduled_at' => $scheduledDate,
                'status' => $status,
                'created_by' => $createdBy,
                'notes' => 'Order untuk proyek konstruksi. Harap bongkar di gudang belakang.',
            ];

            if ($status === OrderStatus::DELIVERED) {
                $orderData['delivered_at'] = $scheduledDate->copy()->addHours(4);
            }

            if ($status === OrderStatus::CANCELLED) {
                $orderData['notes'] .= "\n\nAlasan pembatalan: Permintaan klien - jadwal berubah";
            }

            $order = Order::create($orderData);
            $orders[] = $order;
        }

        return $orders;
    }

    /**
     * Generate unique order code
     * Format: PML-YYYYMM-XXXXXX (e.g., PML-202606-A3K9RT)
     */
    private function generateOrderCode(): string
    {
        do {
            $code = 'PML-' . now()->format('Ym') . '-' . strtoupper(\Illuminate\Support\Str::random(6));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }

    private function createOrderAssignments(array $orders, array $drivers, array $vehicles): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
        $assignedBy = $admin ? $admin->id : 1;

        // Assign drivers to orders with status ASSIGNED, ON_DELIVERY, or DELIVERED
        foreach ($orders as $index => $order) {
            if (in_array($order->status, [OrderStatus::ASSIGNED, OrderStatus::ON_DELIVERY, OrderStatus::DELIVERED])) {
                $driver = $drivers[$index % count($drivers)];
                $vehicle = $vehicles[$index % count($vehicles)];

                OrderAssignment::create([
                    'order_id' => $order->id,
                    'driver_id' => $driver->id,
                    'vehicle_id' => $vehicle->id,
                    'carrier_id' => null, // Optional field
                    'assigned_by' => $assignedBy,
                    'assigned_at' => $order->created_at->addHours(2),
                    'estimated_arrival' => $order->scheduled_at,
                    'is_active' => !in_array($order->status, [OrderStatus::DELIVERED, OrderStatus::CANCELLED]),
                    'notes' => 'Driver dan kendaraan sudah dikonfirmasi',
                ]);
            }
        }
    }

    private function createTrackingLogs(array $orders): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
        $loggedBy = $admin ? $admin->id : 1;

        foreach ($orders as $order) {
            $currentTime = $order->created_at;

            // Always create PENDING log (initial status)
            TrackingLog::create([
                'order_id' => $order->id,
                'status' => OrderStatus::PENDING->value,
                'notes' => 'Order telah dibuat dan menunggu konfirmasi',
                'logged_by' => $loggedBy,
                'created_at' => $currentTime,
            ]);

            // Create subsequent logs based on order status
            if ($order->status->value !== OrderStatus::PENDING->value) {
                $currentTime = $currentTime->addHour();
                TrackingLog::create([
                    'order_id' => $order->id,
                    'status' => OrderStatus::CONFIRMED->value,
                    'notes' => 'Order telah dikonfirmasi oleh admin',
                    'logged_by' => $loggedBy,
                    'created_at' => $currentTime,
                ]);
            }

            if (in_array($order->status, [OrderStatus::ASSIGNED, OrderStatus::ON_DELIVERY, OrderStatus::DELIVERED])) {
                $currentTime = $currentTime->addHour();
                TrackingLog::create([
                    'order_id' => $order->id,
                    'status' => OrderStatus::ASSIGNED->value,
                    'notes' => 'Driver dan kendaraan telah ditugaskan',
                    'logged_by' => $loggedBy,
                    'created_at' => $currentTime,
                ]);
            }

            if (in_array($order->status, [OrderStatus::ON_DELIVERY, OrderStatus::DELIVERED])) {
                $currentTime = $currentTime->addHours(2);
                TrackingLog::create([
                    'order_id' => $order->id,
                    'status' => OrderStatus::ON_DELIVERY->value,
                    'notes' => 'Paket sedang dalam perjalanan ke tujuan',
                    'logged_by' => $loggedBy,
                    'created_at' => $currentTime,
                ]);
            }

            if ($order->status === OrderStatus::DELIVERED) {
                $currentTime = $currentTime->addHours(3);
                TrackingLog::create([
                    'order_id' => $order->id,
                    'status' => OrderStatus::DELIVERED->value,
                    'notes' => 'Paket telah diterima oleh penerima',
                    'logged_by' => $loggedBy,
                    'created_at' => $currentTime,
                ]);
            }

            if ($order->status === OrderStatus::CANCELLED) {
                $currentTime = $currentTime->addMinutes(30);
                TrackingLog::create([
                    'order_id' => $order->id,
                    'status' => OrderStatus::CANCELLED->value,
                    'notes' => 'Order dibatalkan - Permintaan klien, jadwal berubah',
                    'logged_by' => $loggedBy,
                    'created_at' => $currentTime,
                ]);
            }
        }
    }

    private function createDocuments(array $orders): void
    {
        $admin = User::whereHas('roles', fn($q) => $q->where('name', 'admin'))->first();
        $createdBy = $admin ? $admin->id : 1;

        // Create documents for delivered orders
        foreach ($orders as $index => $order) {
            if (in_array($order->status, [OrderStatus::ON_DELIVERY, OrderStatus::DELIVERED])) {
                // Surat Jalan
                Document::create([
                    'order_id' => $order->id,
                    'type' => DocumentType::SURAT_JALAN,
                    'document_number' => 'SJ-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                    'issued_at' => $order->created_at->addDay(),
                    'created_by' => $createdBy,
                    'notes' => 'Surat jalan untuk pengiriman material',
                ]);
            }

            if ($order->status === OrderStatus::DELIVERED) {
                // Invoice
                Document::create([
                    'order_id' => $order->id,
                    'type' => DocumentType::INVOICE,
                    'document_number' => 'INV-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                    'issued_at' => $order->delivered_at,
                    'created_by' => $createdBy,
                    'notes' => 'Invoice pembayaran',
                ]);

                // Proof of Delivery
                Document::create([
                    'order_id' => $order->id,
                    'type' => DocumentType::POD,
                    'document_number' => 'POD-' . str_pad($index + 1, 6, '0', STR_PAD_LEFT),
                    'issued_at' => $order->delivered_at,
                    'created_by' => $createdBy,
                    'notes' => 'Bukti penerimaan barang',
                ]);
            }
        }
    }

    private function displaySummary($clients, $materialTypes, $carriers, $drivers, $vehicles, $orders): void
    {
        $this->command->newLine();
        $this->command->table(
            ['Resource', 'Count', 'Details'],
            [
                ['Clients', count($clients), '5 companies'],
                ['Material Types', count($materialTypes), '8 types'],
                ['Carriers', count($carriers), '3 carriers'],
                ['Drivers', count($drivers), '5 drivers with users'],
                ['Vehicles', count($vehicles), '5 vehicles (various types)'],
                ['Orders', count($orders), 'Mixed statuses (Pending to Delivered)'],
                ['Order Assignments', OrderAssignment::count(), 'For orders with drivers'],
                ['Tracking Logs', TrackingLog::count(), 'Full timeline history'],
                ['Documents', Document::count(), 'SJ, Invoice, POD'],
            ]
        );

        $this->command->newLine();
        $this->command->info('📋 Order Status Distribution:');
        foreach (OrderStatus::cases() as $status) {
            $count = Order::where('status', $status)->count();
            if ($count > 0) {
                $this->command->line("   • {$status->label()}: {$count}");
            }
        }

        $this->command->newLine();
        $this->command->info('🧪 Test Tracking URLs:');
        $this->command->line('   • http://primalogi.test/tracking/' . Order::first()?->order_code);
        $this->command->line('   • http://primalogi.test/tracking/' . Order::skip(1)->first()?->order_code);
    }
}
