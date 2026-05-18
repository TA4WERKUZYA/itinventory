<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'login')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->string('login')->unique()->after('full_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('employees', 'login')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('login');
            });
        }
    }
};
