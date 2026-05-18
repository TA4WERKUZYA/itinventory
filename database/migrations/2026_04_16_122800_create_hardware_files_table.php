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
            $table->foreignId('uploaded_by')->constrained('users');
            $table->string('name'); // Оригинальное имя файла
            $table->string('filename'); // Имя на сервере
            $table->string('path'); // Путь к файлу
            $table->string('mime_type');
            $table->integer('size'); // Размер в байтах
            $table->string('type')->default('document'); // document, contract, act, photo, other
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hardware_files');
    }
};