<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('client_inn');
            $table->string('client_name');
            $table->unsignedBigInteger('manager_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('stage_id');
            $table->decimal('revenue_plan', 15, 2)->default(0);
            $table->decimal('revenue_fact', 15, 2)->default(0);
            $table->decimal('costs', 15, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};