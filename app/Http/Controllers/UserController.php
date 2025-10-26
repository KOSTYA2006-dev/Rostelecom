<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\ProjectStage;
use App\Models\Service;
use App\Models\User;
use App\Models\ProjectChange;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function dashboard()
    {
        // Получаем общие показатели
        $stats = $this->getGeneralStats();
        
        // Получаем статистику по менеджерам
        $managersStats = $this->getManagersStats();
        
        // Получаем статистику по услугам
        $servicesStats = $this->getServicesStats();
        
        // Получаем статистику по этапам
        $stagesStats = $this->getStagesStats();
        
        // Получаем прогнозную аналитику
        $predictiveAnalytics = $this->getPredictiveAnalytics();
        
        // Получаем аналитику времени
        $timeAnalytics = $this->getTimeAnalytics();
        
        // Получаем последние изменения
        $recentChanges = ProjectChange::with(['project', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('user', compact(
            'stats', 
            'managersStats', 
            'servicesStats', 
            'stagesStats', 
            'predictiveAnalytics', 
            'timeAnalytics',
            'recentChanges'
        ));
    }
    
    private function getGeneralStats()
    {
        $totalProjects = Project::count();
        $totalRevenue = Project::sum('revenue_fact') ?? 0;
        $activeManagers = User::where('role', 'user')->count();
        $activeProjects = Project::where('is_active', true)->count();
        
        // Расчет изменений за месяц
        $lastMonth = Carbon::now()->subMonth();
        $projectsLastMonth = Project::where('created_at', '>=', $lastMonth)->count();
        $revenueLastMonth = Project::where('created_at', '>=', $lastMonth)->sum('revenue_fact') ?? 0;
        
        $projectsChange = $totalProjects > 0 ? (($projectsLastMonth / $totalProjects) * 100) : 0;
        $revenueChange = $totalRevenue > 0 ? (($revenueLastMonth / $totalRevenue) * 100) : 0;
        
        return [
            'total_projects' => $totalProjects,
            'total_revenue' => $totalRevenue,
            'active_managers' => $activeManagers,
            'active_projects' => $activeProjects,
            'projects_change' => round($projectsChange, 1),
            'revenue_change' => round($revenueChange, 1),
        ];
    }
    
    private function getManagersStats()
    {
        return User::where('role', 'user')
            ->withCount('projects')
            ->withSum('projects', 'revenue_fact')
            ->get()
            ->map(function($manager) {
                $projectsCount = $manager->projects_count ?? 0;
                $revenue = $manager->projects_sum_revenue_fact ?? 0;
                
                // Простой расчет рейтинга на основе количества проектов и выручки
                $rating = 0;
                if ($projectsCount > 0) {
                    $rating = min(10, 5 + ($projectsCount * 0.3) + ($revenue / 100000 * 0.1));
                }
                
                return [
                    'id' => $manager->id,
                    'name' => $manager->fio,
                    'position' => 'Менеджер проектов',
                    'projects_count' => $projectsCount,
                    'revenue' => $revenue,
                    'rating' => round($rating, 1),
                ];
            })
            ->sortByDesc('revenue')
            ->take(6)
            ->values();
    }
    
    private function getServicesStats()
    {
        $totalRevenue = Project::sum('revenue_fact') ?? 0;
        
        return Service::withCount('projects')
            ->withSum('projects', 'revenue_fact')
            ->get()
            ->map(function($service) use ($totalRevenue) {
                $projectsCount = $service->projects_count ?? 0;
                $revenue = $service->projects_sum_revenue_fact ?? 0;
                $avgCost = $projectsCount > 0 ? $revenue / $projectsCount : 0;
                $percentage = $totalRevenue > 0 ? ($revenue / $totalRevenue) * 100 : 0;
                
                // Расчет среднего времени (примерные данные)
                $avgTime = $this->getAverageProjectTime($service->id);
                
                return [
                    'id' => $service->id,
                    'name' => $service->name,
                    'projects_count' => $projectsCount,
                    'revenue' => $revenue,
                    'avg_cost' => $avgCost,
                    'avg_time' => $avgTime,
                    'percentage' => round($percentage, 1),
                ];
            })
            ->sortByDesc('revenue')
            ->values();
    }
    
    private function getStagesStats()
    {
        $totalProjects = Project::count();
        
        return ProjectStage::withCount('projects')
            ->get()
            ->map(function($stage) use ($totalProjects) {
                $count = $stage->projects_count ?? 0;
                $percentage = $totalProjects > 0 ? ($count / $totalProjects) * 100 : 0;
                
                return [
                    'id' => $stage->id,
                    'name' => $stage->name,
                    'count' => $count,
                    'percentage' => round($percentage, 1),
                ];
            })
            ->sortByDesc('count')
            ->values();
    }
    
    private function getPredictiveAnalytics()
    {
        // Прогноз выручки на основе текущих данных
        $currentRevenue = Project::sum('revenue_fact') ?? 0;
        $monthlyGrowth = 0.08; // 8% рост в месяц
        
        $nextMonthRevenue = $currentRevenue * (1 + $monthlyGrowth);
        $quarterlyRevenue = $currentRevenue * (1 + $monthlyGrowth * 3);
        $yearlyRevenue = $currentRevenue * (1 + $monthlyGrowth * 12);
        
        // Прогноз завершения проектов
        $activeProjects = Project::where('is_active', true)->count();
        $completedProjects = Project::whereHas('stage', function($q) {
            $q->where('is_final', true);
        })->count();
        
        $completionRate = $activeProjects > 0 ? ($completedProjects / ($activeProjects + $completedProjects)) : 0;
        
        return [
            'revenue_forecast' => [
                'next_month' => [
                    'amount' => $nextMonthRevenue,
                    'probability' => 85
                ],
                'quarter' => [
                    'amount' => $quarterlyRevenue,
                    'probability' => 78
                ],
                'year' => [
                    'amount' => $yearlyRevenue,
                    'probability' => 72
                ]
            ],
            'completion_forecast' => [
                'active_projects' => $activeProjects,
                'completion_rate' => round($completionRate * 100, 1),
                'probability' => round($completionRate * 100, 1)
            ]
        ];
    }
    
    private function getTimeAnalytics()
    {
        // Получаем среднее время на каждом этапе
        $stages = ProjectStage::all();
        $timeBreakdown = [];
        
        foreach ($stages as $stage) {
            $avgTime = $this->getAverageStageTime($stage->id);
            $timeBreakdown[] = [
                'stage' => $stage->name,
                'duration' => $avgTime
            ];
        }
        
        return [
            'time_breakdown' => $timeBreakdown,
            'total_avg_time' => Project::whereNotNull('end_date')
                ->selectRaw('AVG(DATEDIFF(end_date, start_date)) as avg_duration')
                ->value('avg_duration') ?? 0
        ];
    }
    
    private function getAverageProjectTime($serviceId)
    {
        return Project::where('service_id', $serviceId)
            ->whereNotNull('end_date')
            ->selectRaw('AVG(DATEDIFF(end_date, start_date)) as avg_duration')
            ->value('avg_duration') ?? 0;
    }
    
    private function getAverageStageTime($stageId)
    {
        // Получаем среднее время нахождения проекта на этапе
        $changes = ProjectChange::where('field_name', 'stage_id')
            ->where('new_value', $stageId)
            ->get();
        
        if ($changes->count() > 0) {
            $totalTime = 0;
            $count = 0;
            
            foreach ($changes as $change) {
                $nextChange = ProjectChange::where('project_id', $change->project_id)
                    ->where('field_name', 'stage_id')
                    ->where('created_at', '>', $change->created_at)
                    ->orderBy('created_at')
                    ->first();
                
                if ($nextChange) {
                    $timeDiff = $change->created_at->diffInDays($nextChange->created_at);
                    $totalTime += $timeDiff;
                    $count++;
                }
            }
            
            return $count > 0 ? round($totalTime / $count, 1) : 0;
        }
        
        return 0;
    }
    
    public function getHistory(Request $request)
    {
        $query = ProjectChange::with(['project', 'user']);
        
        // Фильтры
        if ($request->filled('date_from')) {
            $query->where('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->where('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('change_type')) {
            $query->where('change_type', $request->change_type);
        }
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        $changes = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return response()->json([
            'success' => true,
            'data' => $changes
        ]);
    }
}