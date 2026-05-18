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
        Schema::create('user_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('office_id')->nullable()->constrained('offices')->onDelete('cascade');
            $table->string('action', 20); // 'create', 'update', 'delete', 'assign', 'unassign'
            $table->string('entity_type', 30); // 'employee', 'hardware', 'printer', 'cartridge'
            $table->unsignedBigInteger('entity_id');
            $table->string('description', 255)->nullable(); // e.g. "Created employee John Doe"
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'ua_user_created_idx');
            $table->index(['office_id', 'created_at'], 'ua_office_created_idx');
            $table->index(['action', 'entity_type'], 'ua_action_entity_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_activities');
    }
};
