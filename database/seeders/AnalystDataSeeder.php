<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProjectStage;
use App\Models\Service;
use App\Models\Project;
use App\Models\ProjectChange;
use App\Models\User;
use Carbon\Carbon;

class AnalystDataSeeder extends Seeder
{
    public function run(): void
    {
        // Создаем этапы проектов
        $stages = [
            ['name' => 'Инициация', 'color' => '#3b82f6', 'order' => 1, 'is_final' => false],
            ['name' => 'Планирование', 'color' => '#8b5cf6', 'order' => 2, 'is_final' => false],
            ['name' => 'Выполнение', 'color' => '#f59e0b', 'order' => 3, 'is_final' => false],
            ['name' => 'Контроль', 'color' => '#ef4444', 'order' => 4, 'is_final' => false],
            ['name' => 'Завершение', 'color' => '#10b981', 'order' => 5, 'is_final' => true],
            ['name' => 'На паузе', 'color' => '#6b7280', 'order' => 6, 'is_final' => false],
        ];

        foreach ($stages as $stage) {
            ProjectStage::create($stage);
        }

        // Создаем услуги
        $services = [
            ['name' => 'Интернет для бизнеса', 'description' => 'Высокоскоростной интернет для корпоративных клиентов', 'base_price' => 5000],
            ['name' => 'Телефония', 'description' => 'Корпоративная телефония и видеосвязь', 'base_price' => 3000],
            ['name' => 'Облачные решения', 'description' => 'Облачные сервисы и хостинг', 'base_price' => 10000],
            ['name' => 'Кибербезопасность', 'description' => 'Защита корпоративных данных', 'base_price' => 15000],
            ['name' => 'IT-консалтинг', 'description' => 'Консультации по IT-инфраструктуре', 'base_price' => 8000],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Получаем пользователей и создаем проекты
        $users = User::where('role', 'user')->get();
        $stages = ProjectStage::all();
        $services = Service::all();

        if ($users->count() > 0 && $stages->count() > 0 && $services->count() > 0) {
            // Создаем тестовые проекты
            $projects = [
                [
                    'name' => 'Внедрение корпоративного интернета в ООО "ТехноПром"',
                    'client_inn' => '1234567890',
                    'client_name' => 'ООО "ТехноПром"',
                    'manager_id' => $users->first()->id,
                    'service_id' => $services->where('name', 'Интернет для бизнеса')->first()->id,
                    'stage_id' => $stages->where('name', 'Выполнение')->first()->id,
                    'revenue_plan' => 150000,
                    'revenue_fact' => 120000,
                    'costs' => 80000,
                    'start_date' => Carbon::now()->subDays(30),
                    'description' => 'Подключение высокоскоростного интернета для офиса на 50 рабочих мест'
                ],
                [
                    'name' => 'Настройка корпоративной телефонии в АО "СтройМаш"',
                    'client_inn' => '2345678901',
                    'client_name' => 'АО "СтройМаш"',
                    'manager_id' => $users->skip(1)->first()?->id ?? $users->first()->id,
                    'service_id' => $services->where('name', 'Телефония')->first()->id,
                    'stage_id' => $stages->where('name', 'Планирование')->first()->id,
                    'revenue_plan' => 80000,
                    'revenue_fact' => 0,
                    'costs' => 20000,
                    'start_date' => Carbon::now()->subDays(15),
                    'description' => 'Внедрение IP-телефонии для 30 сотрудников'
                ],
                [
                    'name' => 'Миграция в облако для ЗАО "ФинансГрупп"',
                    'client_inn' => '3456789012',
                    'client_name' => 'ЗАО "ФинансГрупп"',
                    'manager_id' => $users->first()->id,
                    'service_id' => $services->where('name', 'Облачные решения')->first()->id,
                    'stage_id' => $stages->where('name', 'Завершение')->first()->id,
                    'revenue_plan' => 300000,
                    'revenue_fact' => 280000,
                    'costs' => 150000,
                    'start_date' => Carbon::now()->subDays(60),
                    'end_date' => Carbon::now()->subDays(5),
                    'description' => 'Перенос корпоративных данных в облачную инфраструктуру'
                ],
                [
                    'name' => 'Аудит безопасности ИТ-инфраструктуры ООО "МедиаСервис"',
                    'client_inn' => '4567890123',
                    'client_name' => 'ООО "МедиаСервис"',
                    'manager_id' => $users->skip(1)->first()?->id ?? $users->first()->id,
                    'service_id' => $services->where('name', 'Кибербезопасность')->first()->id,
                    'stage_id' => $stages->where('name', 'Контроль')->first()->id,
                    'revenue_plan' => 200000,
                    'revenue_fact' => 180000,
                    'costs' => 100000,
                    'start_date' => Carbon::now()->subDays(45),
                    'description' => 'Комплексный аудит информационной безопасности'
                ],
                [
                    'name' => 'IT-консалтинг для ПАО "ТрансЛогистик"',
                    'client_inn' => '5678901234',
                    'client_name' => 'ПАО "ТрансЛогистик"',
                    'manager_id' => $users->first()->id,
                    'service_id' => $services->where('name', 'IT-консалтинг')->first()->id,
                    'stage_id' => $stages->where('name', 'Инициация')->first()->id,
                    'revenue_plan' => 120000,
                    'revenue_fact' => 0,
                    'costs' => 10000,
                    'start_date' => Carbon::now()->subDays(7),
                    'description' => 'Консультации по модернизации IT-инфраструктуры'
                ],
                [
                    'name' => 'Внедрение системы видеонаблюдения в ТЦ "МегаМолл"',
                    'client_inn' => '6789012345',
                    'client_name' => 'ТЦ "МегаМолл"',
                    'manager_id' => $users->skip(1)->first()?->id ?? $users->first()->id,
                    'service_id' => $services->where('name', 'Кибербезопасность')->first()->id,
                    'stage_id' => $stages->where('name', 'На паузе')->first()->id,
                    'revenue_plan' => 250000,
                    'revenue_fact' => 50000,
                    'costs' => 30000,
                    'start_date' => Carbon::now()->subDays(90),
                    'description' => 'Установка системы IP-видеонаблюдения'
                ],
            ];

            foreach ($projects as $projectData) {
                $project = Project::create($projectData);
                
                // Создаем историю изменений для проекта
                $this->createProjectChanges($project, $users->first());
            }
        }
    }

    private function createProjectChanges($project, $user)
    {
        $changes = [
            [
                'project_id' => $project->id,
                'user_id' => $user->id,
                'field_name' => 'stage_id',
                'old_value' => null,
                'new_value' => $project->stage_id,
                'change_type' => 'project_created',
                'created_at' => $project->start_date,
            ],
            [
                'project_id' => $project->id,
                'user_id' => $user->id,
                'field_name' => 'revenue_plan',
                'old_value' => null,
                'new_value' => $project->revenue_plan,
                'change_type' => 'revenue_change',
                'created_at' => $project->start_date->addDays(1),
            ],
        ];

        // Если есть фактическая выручка, добавляем изменение
        if ($project->revenue_fact > 0) {
            $changes[] = [
                'project_id' => $project->id,
                'user_id' => $user->id,
                'field_name' => 'revenue_fact',
                'old_value' => 0,
                'new_value' => $project->revenue_fact,
                'change_type' => 'revenue_change',
                'created_at' => $project->start_date->addDays(rand(5, 30)),
            ];
        }

        // Если проект завершен, добавляем изменение этапа
        if ($project->end_date) {
            $changes[] = [
                'project_id' => $project->id,
                'user_id' => $user->id,
                'field_name' => 'stage_id',
                'old_value' => $project->stage_id,
                'new_value' => \App\Models\ProjectStage::where('name', 'Завершение')->first()->id,
                'change_type' => 'stage_change',
                'created_at' => $project->end_date,
            ];
        }

        foreach ($changes as $change) {
            ProjectChange::create($change);
        }
    }
}