<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cartridge_models', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // Производитель
            $table->string('model'); // Модель картриджа
            $table->string('color')->default('black'); // black, cyan, magenta, yellow
            $table->integer('resource_pages')->nullable(); // Ресурс в страницах
            $table->text('description')->nullable();
            $table->timestamps();
            
            $table->unique(['brand', 'model']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cartridge_models');
    }
};