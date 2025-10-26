<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectStage;
use App\Models\Service;
use App\Models\User;
use App\Models\ProjectChange;
use Carbon\Carbon;

class ProjectController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = auth()->user();
        
        $query = Project::with(['manager', 'service', 'stage']);
        
        if ($user->role === 'user') {
            $query->where('manager_id', $user->id);
        }
        
        $projects = $query->orderBy('created_at', 'desc')->paginate(10);
        
        $project = null;
        if ($request->has('project_id')) {
            $project = Project::with(['manager', 'service', 'stage'])->find($request->project_id);
        }
        
        if (!$project) {
            $project = $projects->first() ?? Project::first();
        }
        
        $services = Service::all();
        $stages = ProjectStage::all();
        $managers = User::whereIn('role', ['manager', 'admin', 'user'])->get();
        
        $changes = [];
        if ($project) {
            $changes = ProjectChange::where('project_id', $project->id)
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->get();
        }
        
        $monthlyFinances = [];
        if ($project) {
            $monthlyFinances = \App\Models\ProjectMonthlyFinance::where('project_id', $project->id)
                ->orderBy('year')
                ->orderBy('month')
                ->get()
                ->map(function($finance) {
                    return [
                        'period' => $finance->month . ' ' . $finance->year,
                        'revenue' => $finance->revenue,
                        'costs' => $finance->costs,
                        'profit' => $finance->revenue - $finance->costs,
                    ];
                });
        }
        
        return view('project-card', compact('projects', 'project', 'services', 'stages', 'managers', 'changes', 'monthlyFinances'));
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'client_inn' => 'required|string|max:20',
            'client_name' => 'required|string|max:255',
            'service_id' => 'required|exists:services,id',
            'manager_id' => 'required|exists:users,id',
            'stage_id' => 'required|exists:project_stages,id',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after:start_date',
            'description' => 'nullable|string',
            'comments' => 'nullable|string',
            'plans' => 'nullable|string',
        ]);
        
        $project = Project::first();
        
        if (!$project) {
            $project = new Project();
        }
        
        // Сохраняем старые значения для истории
        $oldValues = [
            'name' => $project->name,
            'stage_id' => $project->stage_id,
            'revenue_plan' => $project->revenue_plan,
        ];
        
        // Обновляем проект
        $project->fill($request->all());
        $project->save();
        
        // Создаем записи в истории изменений
        $this->createChangeHistory($project, $oldValues, $request);
        
        return response()->json([
            'success' => true,
            'message' => 'Проект успешно обновлен',
            'project' => $project
        ]);
    }
    
    public function getFinancialData(Request $request)
    {
        $period = $request->get('period', 'month');
        $project = Project::first();
        
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Проект не найден'
            ]);
        }
        
        $dateFrom = $this->getPeriodStart($period);
        $dateTo = $this->getPeriodEnd($period);
        
        // Здесь можно добавить логику получения финансовых данных по периодам
        $financialData = [
            'revenue_plan' => $project->revenue_plan,
            'revenue_fact' => $project->revenue_fact,
            'costs' => $project->costs,
            'profit' => $project->revenue_fact - $project->costs,
            'period' => $period,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];
        
        return response()->json([
            'success' => true,
            'data' => $financialData
        ]);
    }
    
    private function createTestProject()
    {
        $project = new Project();
        $project->name = 'Внедрение корпоративного интернета в ООО ТехноПром';
        $project->client_inn = '1234567890';
        $project->client_name = 'ООО ТехноПром';
        $project->manager_id = 1;
        $project->service_id = 1;
        $project->stage_id = 3;
        $project->revenue_plan = 150000;
        $project->revenue_fact = 120000;
        $project->costs = 80000;
        $project->start_date = Carbon::now()->subDays(30);
        $project->end_date = Carbon::now()->addDays(60);
        $project->description = 'Подключение высокоскоростного интернета для офиса на 50 рабочих мест';
        $project->is_active = true;
        $project->save();
        
        return $project;
    }
    
    private function createChangeHistory($project, $oldValues, $request)
    {
        $userId = auth()->id() ?? 1; // ID текущего пользователя или 1 по умолчанию
        
        // Проверяем изменения
        if ($oldValues['name'] !== $project->name) {
            ProjectChange::create([
                'project_id' => $project->id,
                'user_id' => $userId,
                'field_name' => 'name',
                'old_value' => $oldValues['name'],
                'new_value' => $project->name,
                'change_type' => 'project_updated',
            ]);
        }
        
        if ($oldValues['stage_id'] != $project->stage_id) {
            $oldStage = ProjectStage::find($oldValues['stage_id']);
            $newStage = ProjectStage::find($project->stage_id);
            
            ProjectChange::create([
                'project_id' => $project->id,
                'user_id' => $userId,
                'field_name' => 'stage_id',
                'old_value' => $oldStage ? $oldStage->name : null,
                'new_value' => $newStage ? $newStage->name : null,
                'change_type' => 'stage_change',
            ]);
        }
        
        if ($oldValues['revenue_plan'] != $project->revenue_plan) {
            ProjectChange::create([
                'project_id' => $project->id,
                'user_id' => $userId,
                'field_name' => 'revenue_plan',
                'old_value' => $oldValues['revenue_plan'],
                'new_value' => $project->revenue_plan,
                'change_type' => 'revenue_change',
            ]);
        }
        
        // Добавляем комментарии и планы как отдельные записи
        if ($request->filled('comments')) {
            ProjectChange::create([
                'project_id' => $project->id,
                'user_id' => $userId,
                'field_name' => 'comments',
                'old_value' => null,
                'new_value' => $request->comments,
                'change_type' => 'comment_added',
            ]);
        }
        
        if ($request->filled('plans')) {
            ProjectChange::create([
                'project_id' => $project->id,
                'user_id' => $userId,
                'field_name' => 'plans',
                'old_value' => null,
                'new_value' => $request->plans,
                'change_type' => 'plans_updated',
            ]);
        }
    }
    
    private function getPeriodStart($period)
    {
        switch ($period) {
            case 'year':
                return Carbon::now()->startOfYear();
            case 'quarter':
                return Carbon::now()->startOfQuarter();
            default:
                return Carbon::now()->startOfMonth();
        }
    }
    
    private function getPeriodEnd($period)
    {
        switch ($period) {
            case 'year':
                return Carbon::now()->endOfYear();
            case 'quarter':
                return Carbon::now()->endOfQuarter();
            default:
                return Carbon::now()->endOfMonth();
        }
    }
}