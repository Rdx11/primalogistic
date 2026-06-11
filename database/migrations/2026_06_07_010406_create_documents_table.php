<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['surat_jalan', 'invoice', 'pod']);
            $table->string('document_number')->unique();
            $table->string('file_path')->nullable();
            $table->text('notes')->nullable();
            $table->date('issued_at');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            $table->index('order_id');
            $table->index('type');
            $table->index('document_number');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
