<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hardware', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('office_id');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->string('type');
            $table->string('name');
            $table->string('serial_number')->unique();
            $table->string('inventory_number')->unique();
            $table->text('description')->nullable();
            $table->enum('status', ['active', 'available', 'repair', 'decommissioned'])->default('available');
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index(['office_id', 'status']);
            $table->index(['employee_id', 'assigned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hardware');
    }
};
