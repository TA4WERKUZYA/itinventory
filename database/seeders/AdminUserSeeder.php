<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Office;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['login' => 'admin'],
            [
                'name' => 'Главный Администратор',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123!'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Создаем тестовый офис
        $office = Office::firstOrCreate(
            ['slug' => 'main-office'],
            [
                'name' => 'Главный офис',
                'address' => 'ул. Примерная, 123',
                'description' => 'Центральный офис компании',
                'is_active' => true,
            ]
        );

        $this->command->info('=====================================');
        $this->command->info('Администратор успешно создан!');
        $this->command->info('=====================================');
        $this->command->info('Логин: admin');
        $this->command->info('Пароль: password123!');
        $this->command->info('=====================================');
    }
}