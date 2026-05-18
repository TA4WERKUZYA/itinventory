<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hardware_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hardware_id')->constrained()->cascadeOnDelete();
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->unsignedBigInteger('assigned_by')->nullable();
            $table->unsignedBigInteger('returned_by')->nullable();
            $table->timestamp('assigned_at');
            $table->timestamp('returned_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['hardware_id', 'returned_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hardware_assignments');
    }
};
