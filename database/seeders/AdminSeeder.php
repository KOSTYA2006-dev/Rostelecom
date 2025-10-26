<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Создаем администратора
        User::create([
            'fio' => 'Администратор Системы',
            'email' => 'admin@rostel.ru',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Создаем тестового аналитика
        User::create([
            'fio' => 'Аналитик Тестовый',
            'email' => 'analyst@rostel.ru',
            'password' => Hash::make('analyst123'),
            'role' => 'analyst',
        ]);

        // Создаем тестового пользователя
        User::create([
            'fio' => 'Пользователь Тестовый',
            'email' => 'user@rostel.ru',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        // Создаем пользователя ожидающего активации
        User::create([
            'fio' => 'Новый Пользователь',
            'email' => 'newuser@rostel.ru',
            'password' => null,
            'role' => null,
        ]);

        $this->command->info('Пользователи созданы:');
        $this->command->info('Админ: admin@rostel.ru / admin123');
        $this->command->info('Аналитик: analyst@rostel.ru / analyst123');
        $this->command->info('Пользователь: user@rostel.ru / user123');
        $this->command->info('Ожидает активации: newuser@rostel.ru');
    }
}