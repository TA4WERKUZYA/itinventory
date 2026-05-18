<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('printer_cartridge_compatibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('printer_model_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cartridge_model_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            
            // Указываем короткое имя для уникального ключа
            $table->unique(['printer_model_id', 'cartridge_model_id'], 'printer_cartridge_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('printer_cartridge_compatibilities');
    }
};