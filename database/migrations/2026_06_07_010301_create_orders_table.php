<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->foreignId('client_id')->constrained()->onDelete('restrict');
            $table->foreignId('material_type_id')->constrained()->onDelete('restrict');
            $table->text('origin_address');
            $table->text('destination_address');
            $table->decimal('origin_lat', 10, 8)->nullable();
            $table->decimal('origin_lng', 11, 8)->nullable();
            $table->decimal('destination_lat', 10, 8)->nullable();
            $table->decimal('destination_lng', 11, 8)->nullable();
            $table->decimal('weight_kg', 10, 2);
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending',
                'confirmed',
                'assigned',
                'on_delivery',
                'delivered',
                'cancelled',
            ])->default('pending');
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
            $table->softDeletes();

            $table->index('order_code');
            $table->index('status');
            $table->index('client_id');
            $table->index('created_by');
            $table->index('scheduled_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
