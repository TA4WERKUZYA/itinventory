<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // --- employees table indexes ---
        Schema::table('employees', function (Blueprint $table) {
            $table->index('office_id', 'employees_office_id_idx');
            $table->index('full_name', 'employees_full_name_idx');
            // Composite unique index: login must be unique per office
            $table->unique(['office_id', 'login'], 'employees_office_login_unique');
            // Drop old unique on login if exists (from add_login migration)
            try {
                $table->dropUnique('employees_login_unique');
            } catch (\Exception $e) {
                // Index may not exist, ignore
            }
        });

        // --- hardware table indexes ---
        Schema::table('hardware', function (Blueprint $table) {
            $table->index(['office_id', 'status'], 'hardware_office_status_idx');
            $table->index('employee_id', 'hardware_employee_id_idx');
        });

        // --- printers table indexes ---
        Schema::table('printers', function (Blueprint $table) {
            $table->index(['office_id', 'status'], 'printers_office_status_idx');
            $table->index('printer_model_id', 'printers_model_id_idx');
            $table->index('serial_number', 'printers_serial_idx');
        });

        // --- cartridges table indexes ---
        Schema::table('cartridges', function (Blueprint $table) {
            $table->index(['office_id', 'cartridge_model_id'], 'cartridges_office_model_idx');
        });

        // --- hardware_assignments table indexes ---
        Schema::table('hardware_assignments', function (Blueprint $table) {
            $table->index('hardware_id', 'hw_assign_hardware_id_idx');
            $table->index('employee_id', 'hw_assign_employee_id_idx');
            $table->index('assigned_at', 'hw_assign_assigned_at_idx');
        });

        // --- offices table indexes ---
        Schema::table('offices', function (Blueprint $table) {
            $table->index('slug', 'offices_slug_idx');
            $table->index('is_active', 'offices_is_active_idx');
        });

        // --- printer_cartridge_compatibilities table indexes ---
        Schema::table('printer_cartridge_compatibilities', function (Blueprint $table) {
            // Composite unique index already exists from original migration
            // but ensure indexed columns are individually indexed too
            $table->index('printer_model_id', 'pcc_printer_model_idx');
            $table->index('cartridge_model_id', 'pcc_cartridge_model_idx');
        });

        // --- users table indexes (central database) ---
        Schema::table('users', function (Blueprint $table) {
            $table->index('login', 'users_login_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // --- employees table: drop indexes ---
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex('employees_office_id_idx');
            $table->dropIndex('employees_full_name_idx');
            $table->dropUnique('employees_office_login_unique');
            // Restore old unique on login
            try {
                $table->unique('login', 'employees_login_unique');
            } catch (\Exception $e) {
                // May conflict if data has duplicate logins across offices
            }
        });

        // --- hardware table: drop indexes ---
        Schema::table('hardware', function (Blueprint $table) {
            $table->dropIndex('hardware_office_status_idx');
            $table->dropIndex('hardware_employee_id_idx');
        });

        // --- printers table: drop indexes ---
        Schema::table('printers', function (Blueprint $table) {
            $table->dropIndex('printers_office_status_idx');
            $table->dropIndex('printers_model_id_idx');
            $table->dropIndex('printers_serial_idx');
        });

        // --- cartridges table: drop indexes ---
        Schema::table('cartridges', function (Blueprint $table) {
            $table->dropIndex('cartridges_office_model_idx');
        });

        // --- hardware_assignments table: drop indexes ---
        Schema::table('hardware_assignments', function (Blueprint $table) {
            $table->dropIndex('hw_assign_hardware_id_idx');
            $table->dropIndex('hw_assign_employee_id_idx');
            $table->dropIndex('hw_assign_assigned_at_idx');
        });

        // --- offices table: drop indexes ---
        Schema::table('offices', function (Blueprint $table) {
            $table->dropIndex('offices_slug_idx');
            $table->dropIndex('offices_is_active_idx');
        });

        // --- printer_cartridge_compatibilities table: drop indexes ---
        Schema::table('printer_cartridge_compatibilities', function (Blueprint $table) {
            $table->dropIndex('pcc_printer_model_idx');
            $table->dropIndex('pcc_cartridge_model_idx');
        });

        // --- users table: drop indexes ---
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_login_idx');
        });
    }
};
