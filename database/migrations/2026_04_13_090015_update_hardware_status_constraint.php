<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Для SQLite нужно пересоздать таблицу с новым constraint
        if (DB::connection()->getDriverName() === 'sqlite') {
            // Создаем временную таблицу
            Schema::create('hardware_temp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('office_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type');
                $table->string('name');
                $table->string('serial_number')->unique();
                $table->string('inventory_number')->unique();
                $table->text('description')->nullable();
                $table->enum('status', ['active', 'available', 'repair', 'decommissioned'])->default('available');
                $table->timestamp('assigned_at')->nullable();
                $table->timestamp('returned_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users');
                $table->timestamps();
                
                $table->index(['office_id', 'status']);
                $table->index(['user_id', 'assigned_at']);
            });
            
            // Копируем данные
            DB::statement('INSERT INTO hardware_temp (id, office_id, user_id, type, name, serial_number, inventory_number, description, status, assigned_at, returned_at, created_by, created_at, updated_at) 
                          SELECT id, office_id, user_id, type, name, serial_number, inventory_number, description, 
                          CASE WHEN status = "active" AND user_id IS NULL THEN "available" ELSE status END as status, 
                          assigned_at, returned_at, created_by, created_at, updated_at FROM hardware');
            
            // Удаляем старую таблицу
            Schema::drop('hardware');
            
            // Переименовываем временную
            Schema::rename('hardware_temp', 'hardware');
        } else {
            // Для MySQL/PostgreSQL можно просто изменить enum
            Schema::table('hardware', function (Blueprint $table) {
                $table->enum('status', ['active', 'available', 'repair', 'decommissioned'])->default('available')->change();
            });
        }
    }

    public function down(): void
    {
        // Возвращаем старый enum без 'available'
        if (DB::connection()->getDriverName() === 'sqlite') {
            Schema::create('hardware_temp', function (Blueprint $table) {
                $table->id();
                $table->foreignId('office_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('type');
                $table->string('name');
                $table->string('serial_number')->unique();
                $table->string('inventory_number')->unique();
                $table->text('description')->nullable();
                $table->enum('status', ['active', 'repair', 'decommissioned'])->default('active');
                $table->timestamp('assigned_at')->nullable();
                $table->timestamp('returned_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users');
                $table->timestamps();
                
                $table->index(['office_id', 'status']);
                $table->index(['user_id', 'assigned_at']);
            });
            
            DB::statement('INSERT INTO hardware_temp (id, office_id, user_id, type, name, serial_number, inventory_number, description, status, assigned_at, returned_at, created_by, created_at, updated_at) 
                          SELECT id, office_id, user_id, type, name, serial_number, inventory_number, description, 
                          CASE WHEN status = "available" THEN "active" ELSE status END as status, 
                          assigned_at, returned_at, created_by, created_at, updated_at FROM hardware');
            
            Schema::drop('hardware');
            Schema::rename('hardware_temp', 'hardware');
        } else {
            Schema::table('hardware', function (Blueprint $table) {
                $table->enum('status', ['active', 'repair', 'decommissioned'])->default('active')->change();
            });
        }
    }
};