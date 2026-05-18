<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('printers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('office_id');
            $table->foreignId('printer_model_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('serial_number');
            $table->string('inventory_number');
            $table->string('location')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('network_name')->nullable();
            $table->string('service_contract')->nullable();
            $table->date('purchase_date')->nullable();
            $table->enum('status', ['active', 'repair', 'decommissioned'])->default('active');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('printers');
    }
};
