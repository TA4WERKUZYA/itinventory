<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hardware_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hardware_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('uploaded_by');
            $table->string('name');
            $table->string('filename');
            $table->string('path');
            $table->string('mime_type');
            $table->integer('size');
            $table->string('type')->default('document');
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hardware_files');
    }
};
