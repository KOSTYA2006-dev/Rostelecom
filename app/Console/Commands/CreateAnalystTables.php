<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CreateAnalystTables extends Command
{
    protected $signature = 'create:analyst-tables';
    protected $description = 'Create tables for analyst module';

    public function handle()
    {
        $this->info('Creating analyst tables...');

        // Создаем таблицу project_stages
        DB::statement('
            CREATE TABLE IF NOT EXISTS project_stages (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                color VARCHAR(255) DEFAULT "#007bff",
                `order` INT DEFAULT 0,
                is_final BOOLEAN DEFAULT FALSE,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL
            )
        ');

        // Создаем таблицу services
        DB::statement('
            CREATE TABLE IF NOT EXISTS services (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                description TEXT NULL,
                base_price DECIMAL(10,2) NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL
            )
        ');

        // Создаем таблицу projects
        DB::statement('
            CREATE TABLE IF NOT EXISTS projects (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                client_inn VARCHAR(255) NOT NULL,
                client_name VARCHAR(255) NOT NULL,
                manager_id BIGINT UNSIGNED NOT NULL,
                service_id BIGINT UNSIGNED NOT NULL,
                stage_id BIGINT UNSIGNED NOT NULL,
                revenue_plan DECIMAL(15,2) DEFAULT 0,
                revenue_fact DECIMAL(15,2) DEFAULT 0,
                costs DECIMAL(15,2) DEFAULT 0,
                start_date DATE NOT NULL,
                end_date DATE NULL,
                description TEXT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL
            )
        ');

        // Создаем таблицу project_changes
        DB::statement('
            CREATE TABLE IF NOT EXISTS project_changes (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                project_id BIGINT UNSIGNED NOT NULL,
                user_id BIGINT UNSIGNED NOT NULL,
                field_name VARCHAR(255) NOT NULL,
                old_value TEXT NULL,
                new_value TEXT NULL,
                change_type VARCHAR(255) NOT NULL,
                created_at TIMESTAMP NULL,
                updated_at TIMESTAMP NULL
            )
        ');

        $this->info('Tables created successfully!');
        return 0;
    }
}