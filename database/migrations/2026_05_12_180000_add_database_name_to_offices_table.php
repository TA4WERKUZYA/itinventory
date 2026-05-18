<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('offices', 'database_name')) {
            Schema::table('offices', function (Blueprint $table) {
                $table->string('database_name')->nullable()->after('slug');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('offices', 'database_name')) {
            Schema::table('offices', function (Blueprint $table) {
                $table->dropColumn('database_name');
            });
        }
    }
};
