<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('status');
            $table->text('notes')->nullable();
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->string('photo_path')->nullable();
            $table->foreignId('logged_by')->constrained('users')->onDelete('restrict');
            $table->timestamp('created_at');

            $table->index('order_id');
            $table->index('logged_by');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_logs');
    }
};
