<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;
use App\Models\ProjectStage;
use App\Models\Service;
use App\Models\ProjectChange;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class FullTestDataSeeder extends Seeder
{
    public function run()
    {
        // Создаем пользователей
        $users = [
            [
                'fio' => 'Иванов Иван Иванович',
                'email' => 'ivanov@example.com',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'is_blocked' => false,
            ],
            [
                'fio' => 'Петрова Мария Сергеевна',
                'email' => 'petrova@example.com',
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'is_blocked' => false,
            ],
            [
                'fio' => 'Сидоров Алексей Дмитриевич',
                'email' => 'sidorov@example.com',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'is_blocked' => false,
            ],
            [
                'fio' => 'Смирнов Денис Викторович',
                'email' => 'smirnov@example.com',
                'password' => Hash::make('password123'),
                'role' => 'analyst',
                'is_blocked' => false,
            ],
        ];

        $createdUsers = [];
        foreach ($users as $userData) {
            $existingUser = User::where('email', $userData['email'])->first();
            if ($existingUser) {
                $createdUsers[] = $existingUser;
            } else {
                $createdUsers[] = User::create($userData);
            }
        }

        // Получаем существующие этапы и услуги
        $stages = ProjectStage::all();
        $services = Service::all();

        // Создаем проекты с разными статусами
        $projects = [
            // Новые проекты (последние 3 дня)
            [
                'name' => 'Внедрение интернета 100 Мбит/с',
                'inn' => '7707083893',
                'client_name' => 'ООО "Ромашка"',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[0]->id,
                'project_stage_id' => $stages->where('name', 'Инициация')->first()->id,
                'revenue_plan' => 2500000,
                'revenue_fact' => 0,
                'start_date' => Carbon::now()->subDays(2),
                'end_date' => Carbon::now()->addDays(60),
                'description' => 'Подключение высокоскоростного интернета для нового офиса',
                'status' => 'new',
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'name' => 'Настройка облачного хранилища',
                'inn' => '5001007329',
                'client_name' => 'ИП Сидоров А.В.',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[1]->id,
                'project_stage_id' => $stages->where('name', 'Инициация')->first()->id,
                'revenue_plan' => 1200000,
                'revenue_fact' => 0,
                'start_date' => Carbon::now()->subDays(1),
                'end_date' => Carbon::now()->addDays(30),
                'description' => 'Миграция данных в облачное хранилище',
                'status' => 'new',
                'created_at' => Carbon::now()->subDays(1),
            ],
            
            // Активные проекты
            [
                'name' => 'Модернизация корпоративной сети',
                'inn' => '7707083893',
                'client_name' => 'АО "Технологии"',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[0]->id,
                'project_stage_id' => $stages->where('name', 'Выполнение')->first()->id,
                'revenue_plan' => 4500000,
                'revenue_fact' => 3200000,
                'start_date' => Carbon::now()->subDays(45),
                'end_date' => Carbon::now()->addDays(15),
                'description' => 'Обновление сетевой инфраструктуры',
                'status' => 'active',
                'created_at' => Carbon::now()->subDays(45),
            ],
            [
                'name' => 'Установка системы видеонаблюдения',
                'inn' => '5001007329',
                'client_name' => 'ООО "Безопасность"',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[1]->id,
                'project_stage_id' => $stages->where('name', 'Контроль')->first()->id,
                'revenue_plan' => 3100000,
                'revenue_fact' => 3100000,
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(5),
                'description' => 'Установка 24/7 системы видеомониторинга',
                'status' => 'active',
                'created_at' => Carbon::now()->subDays(30),
            ],
            
            // Завершенные проекты
            [
                'name' => 'Прокладка оптического кабеля',
                'inn' => '7707083893',
                'client_name' => 'ООО "Стройка"',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[0]->id,
                'project_stage_id' => $stages->where('name', 'Завершение')->first()->id,
                'revenue_plan' => 5200000,
                'revenue_fact' => 5200000,
                'start_date' => Carbon::now()->subDays(90),
                'end_date' => Carbon::now()->subDays(10),
                'description' => 'Прокладка оптоволокна для нового офисного центра',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(90),
            ],
            [
                'name' => 'Интеграция CRM системы',
                'inn' => '5001007329',
                'client_name' => 'ООО "Продажи"',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[1]->id,
                'project_stage_id' => $stages->where('name', 'Завершение')->first()->id,
                'revenue_plan' => 2800000,
                'revenue_fact' => 2800000,
                'start_date' => Carbon::now()->subDays(75),
                'end_date' => Carbon::now()->subDays(15),
                'description' => 'Внедрение CRM системы для управления клиентами',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(75),
            ],
            
            // Отмененные проекты
            [
                'name' => 'Облачная миграция',
                'inn' => '7707083893',
                'client_name' => 'ООО "Облако"',
                'service_id' => $services->random()->id,
                'manager_id' => $createdUsers[0]->id,
                'project_stage_id' => $stages->where('name', 'На паузе')->first()->id,
                'revenue_plan' => 1800000,
                'revenue_fact' => 500000,
                'start_date' => Carbon::now()->subDays(60),
                'end_date' => null,
                'description' => 'Миграция на облачную инфраструктуру (отменен клиентом)',
                'status' => 'cancelled',
                'created_at' => Carbon::now()->subDays(60),
            ],
        ];

        foreach ($projects as $projectData) {
            // Убираем статус из данных, так как этого поля нет в таблице
            $status = $projectData['status'];
            unset($projectData['status']);
            
            // Изменяем названия полей
            $projectData['client_inn'] = $projectData['inn'];
            unset($projectData['inn']);
            $projectData['stage_id'] = $projectData['project_stage_id'];
            unset($projectData['project_stage_id']);
            
            $project = Project::create($projectData);
            
            // Создаем изменения для проекта
            $changeTypes = ['stage', 'revenue', 'comment'];
            for ($i = 0; $i < rand(2, 5); $i++) {
                $changeType = $changeTypes[array_rand($changeTypes)];
                
                ProjectChange::create([
                    'project_id' => $project->id,
                    'user_id' => $createdUsers[array_rand($createdUsers)]->id,
                    'change_type' => $changeType,
                    'old_value' => $this->getOldValue($changeType),
                    'new_value' => $this->getNewValue($changeType),
                    'created_at' => $project->created_at->addDays(rand(1, 30)),
                ]);
            }
        }
    }

    private function getOldValue($type)
    {
        switch ($type) {
            case 'stage':
                return 'В работе';
            case 'revenue':
                return '500000';
            case 'comment':
                return 'Начата работа';
            default:
                return '';
        }
    }

    private function getNewValue($type)
    {
        switch ($type) {
            case 'stage':
                return 'На согласовании';
            case 'revenue':
                return '750000';
            case 'comment':
                return 'Проект готов к сдаче';
            default:
                return '';
        }
    }
}

