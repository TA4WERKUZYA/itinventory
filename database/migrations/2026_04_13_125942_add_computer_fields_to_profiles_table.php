<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('pc_name')->nullable()->after('room');
            $table->string('vm_name')->nullable()->after('pc_name');
            $table->string('network_socket')->nullable()->after('vm_name');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['pc_name', 'vm_name', 'network_socket']);
        });
    }
};