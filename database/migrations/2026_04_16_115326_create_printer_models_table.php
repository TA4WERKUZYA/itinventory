<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('printer_models', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // Производитель
            $table->string('model'); // Модель
            $table->string('type')->default('laser'); // laser, inkjet, mfp
            $table->boolean('is_color')->default(false);
            $table->string('format')->default('A4'); // A4, A3
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->unique(['brand', 'model']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('printer_models');
    }
};