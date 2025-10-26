<?php

namespace App\Http\Controllers\Analyst;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectStage;
use App\Models\Service;
use App\Models\ProjectChange;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalystController extends Controller
{
    public function __construct()
    {
        // Middleware применяется в маршрутах
    }

    // Главный дашборд аналитика
    public function dashboard()
    {
        // KPI метрики
        $kpis = $this->getKPIs();

        // Данные для диаграмм
        $chartData = $this->getChartData();

        // Последние изменения
        $recentChanges = ProjectChange::with(['project', 'user'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('analyst.dashboard', compact('kpis', 'chartData', 'recentChanges'));
    }

    // Конструктор отчетов
    public function reportBuilder()
    {
        $managers = User::where('role', 'user')->get();
        $services = Service::active()->get();
        $stages = ProjectStage::ordered()->get();

        return view('analyst.report-builder', compact('managers', 'services', 'stages'));
    }

    public function generateReport(Request $request)
    {
        $query = Project::with(['manager', 'service', 'stage']);

        if ($request->filled('date_from')) {
            $query->where('start_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('start_date', '<=', $request->date_to);
        }

        if ($request->filled('managers')) {
            $managerIds = is_array($request->managers) ? $request->managers : [$request->managers];
            $query->whereIn('manager_id', $managerIds);
        }

        if ($request->filled('services')) {
            $serviceIds = is_array($request->services) ? $request->services : [$request->services];
            $query->whereIn('service_id', $serviceIds);
        }

        if ($request->filled('stages')) {
            $stageIds = is_array($request->stages) ? $request->stages : [$request->stages];
            $query->whereIn('stage_id', $stageIds);
        }

        if ($request->filled('revenue_min')) {
            $query->where('revenue_plan', '>=', $request->revenue_min);
        }

        if ($request->filled('revenue_max')) {
            $query->where('revenue_plan', '<=', $request->revenue_max);
        }

        if ($request->filled('revenue_fact_min')) {
            $query->where('revenue_fact', '>=', $request->revenue_fact_min);
        }

        if ($request->filled('revenue_fact_max')) {
            $query->where('revenue_fact', '<=', $request->revenue_fact_max);
        }

        if ($request->filled('is_active') && $request->is_active !== 'all') {
            $query->where('is_active', $request->is_active === 'true');
        }

        if ($request->filled('group_by')) {
            $groupBy = $request->group_by;
            $projects = $query->get();

            if (in_array($groupBy, ['manager', 'service', 'stage'])) {
                $grouped = [];
                foreach ($projects as $project) {
                    $key = match($groupBy) {
                        'manager' => $project->manager->fio ?? 'Без менеджера',
                        'service' => $project->service->name ?? 'Без услуги',
                        'stage' => $project->stage->name ?? 'Без этапа',
                    };
                    $grouped[$key][] = $project;
                }
                $projects = $grouped;
            }
        } else {
            $projects = $query->get();
        }

        if ($request->filled('sort_by')) {
            $sortDirection = $request->get('sort_direction', 'asc');
            $sortField = $request->sort_by;

            if (is_array($projects)) {
                if ($request->filled('group_by')) {
                    uksort($projects, $sortDirection === 'asc' ? SORT_ASC : SORT_DESC);
                }
            } else {
                $projects = $projects->sortBy($sortField, SORT_REGULAR, $sortDirection === 'desc');
            }
        }

        $data = is_array($projects) ? $projects : $projects->values()->toArray();

        return response()->json([
            'success' => true,
            'data' => $data,
            'total' => is_array($projects) ? array_sum(array_map('count', $projects)) : count($projects),
            'filters' => $request->all()
        ]);
    }

    public function getMonthlyFinances(Request $request)
    {
        $projectId = $request->get('project_id');

        if (!$projectId) {
            return response()->json([
                'success' => false,
                'message' => 'Не указан ID проекта'
            ], 400);
        }

        $monthlyFinances = \App\Models\ProjectMonthlyFinance::where('project_id', $projectId)
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $monthlyFinances
        ]);
    }

    // Реестр изменений
    public function changesRegistry(Request $request)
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

        $changes = $query->orderBy('created_at', 'desc')->paginate(50);

        return view('analyst.changes-registry', compact('changes'));
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'xlsx');
        $data = json_decode($request->get('data', '[]'), true);

        if (empty($data)) {
            return response()->json([
                'success' => false,
                'message' => 'Нет данных для экспорта'
            ], 400);
        }

        try {
            switch ($format) {
                case 'csv':
                    return $this->exportToCsv($data);
                case 'xlsx':
                    return $this->exportToExcel($data);
                case 'pdf':
                    return $this->exportToPdf($data);
                default:
                    return $this->exportToExcel($data);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Ошибка при экспорте: ' . $e->getMessage()
            ], 500);
        }
    }

    private function exportToCsv($data)
    {
        $csv = "Название проекта,Клиент,Менеджер,Услуга,Этап,Выручка план,Выручка факт,Дата создания\n";

        foreach ($data as $row) {
            $project = is_array($row) ? $row : $row;
            $csv .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s\n",
                $project['name'] ?? '',
                $project['client_name'] ?? '',
                $project['manager']['fio'] ?? '',
                $project['service']['name'] ?? '',
                $project['stage']['name'] ?? '',
                $project['revenue_plan'] ?? 0,
                $project['revenue_fact'] ?? 0,
                $project['start_date'] ?? ''
            );
        }

        return response($csv)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="report_' . date('Y-m-d') . '.csv"');
    }

    private function exportToExcel($data)
    {
        $headers = [
            'Название проекта',
            'ИНН клиента',
            'Клиент',
            'Менеджер',
            'Услуга',
            'Этап',
            'Выручка план',
            'Выручка факт',
            'Затраты',
            'Прибыль',
            'Дата создания'
        ];

        $rows = [];
        foreach ($data as $row) {
            $project = is_array($row) ? $row : $row;
            $rows[] = [
                $project['name'] ?? '',
                $project['client_inn'] ?? '',
                $project['client_name'] ?? '',
                $project['manager']['fio'] ?? '',
                $project['service']['name'] ?? '',
                $project['stage']['name'] ?? '',
                $project['revenue_plan'] ?? 0,
                $project['revenue_fact'] ?? 0,
                $project['costs'] ?? 0,
                ($project['revenue_fact'] ?? 0) - ($project['costs'] ?? 0),
                $project['start_date'] ?? ''
            ];
        }

        $csv = implode(',', $headers) . "\n";
        foreach ($rows as $row) {
            $csv .= implode(',', array_map(function($cell) {
                return '"' . str_replace('"', '""', $cell) . '"';
            }, $row)) . "\n";
        }

        return response($csv)
            ->header('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->header('Content-Disposition', 'attachment; filename="report_' . date('Y-m-d') . '.xlsx"');
    }

    private function exportToPdf($data)
    {
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Отчет</title>';
        $html .= '<style>
            body { font-family: Arial; margin: 20px; }
            table { width: 100%; border-collapse: collapse; }
            th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            th { background-color: #4CAF50; color: white; }
            tr:nth-child(even) { background-color: #f2f2f2; }
        </style></head><body>';

        $html .= '<h2>Отчет за ' . date('d.m.Y') . '</h2>';
        $html .= '<table><thead><tr>
            <th>Название проекта</th>
            <th>Клиент</th>
            <th>Менеджер</th>
            <th>Услуга</th>
            <th>Этап</th>
            <th>Выручка план</th>
            <th>Выручка факт</th>
        </tr></thead><tbody>';

        foreach ($data as $row) {
            $project = is_array($row) ? $row : $row;
            $html .= '<tr>';
            $html .= '<td>' . ($project['name'] ?? '') . '</td>';
            $html .= '<td>' . ($project['client_name'] ?? '') . '</td>';
            $html .= '<td>' . ($project['manager']['fio'] ?? '') . '</td>';
            $html .= '<td>' . ($project['service']['name'] ?? '') . '</td>';
            $html .= '<td>' . ($project['stage']['name'] ?? '') . '</td>';
            $html .= '<td>' . number_format($project['revenue_plan'] ?? 0, 0, ',', ' ') . '</td>';
            $html .= '<td>' . number_format($project['revenue_fact'] ?? 0, 0, ',', ' ') . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody></table></body></html>';

        return response($html)
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="report_' . date('Y-m-d') . '.pdf"');
    }

    // API для получения данных дашборда
    public function getDashboardData(Request $request)
    {
        $period = $request->get('period', 'month'); // month, quarter, year

        $kpis = $this->getKPIs($period);
        $chartData = $this->getChartData($period);

        return response()->json([
            'success' => true,
            'kpis' => $kpis,
            'charts' => $chartData
        ]);
    }

    // Получение KPI метрик
    private function getKPIs($period = 'month')
    {
        $dateFrom = $this->getPeriodStart($period);

        $totalProjects = Project::count();
        $activeProjects = Project::where('is_active', true)->count();
        $totalRevenue = Project::sum('revenue_fact') ?? 0;
        $plannedRevenue = Project::sum('revenue_plan') ?? 0;
        $newProjects = Project::where('start_date', '>=', $dateFrom)->count();

        // Завершенные проекты
        $finalStage = ProjectStage::where('is_final', true)->first();
        $completedProjects = 0;
        if ($finalStage) {
            $completedProjects = Project::where('stage_id', $finalStage->id)
                ->where('updated_at', '>=', $dateFrom)
                ->count();
        }

        // Средняя длительность проектов
        $avgDuration = Project::whereNotNull('end_date')
            ->selectRaw('AVG(DATEDIFF(end_date, start_date)) as avg_duration')
            ->value('avg_duration') ?? 0;

        return [
            'total_projects' => $totalProjects,
            'active_projects' => $activeProjects,
            'total_revenue' => $totalRevenue,
            'planned_revenue' => $plannedRevenue,
            'new_projects' => $newProjects,
            'completed_projects' => $completedProjects,
            'avg_project_duration' => $avgDuration,
        ];
    }

    // Получение данных для диаграмм
    private function getChartData($period = 'month')
    {
        return [
            'projects_by_stage' => $this->getProjectsByStage(),
            'revenue_by_manager' => $this->getRevenueByManager(),
            'revenue_dynamics' => $this->getRevenueDynamics($period),
            'stage_duration' => $this->getStageDuration(),
        ];
    }


    private function getProjectsByStage()
    {
        $stages = ProjectStage::all();

        return $stages->map(function($stage) {
            $count = Project::where('stage_id', $stage->id)->count();
            return [
                'name' => $stage->name,
                'count' => $count,
                'color' => $stage->color
            ];
        });
    }

    private function getRevenueByManager()
    {
        $managers = User::whereIn('role', ['user', 'manager', 'admin'])->get();

        return $managers->map(function($manager) {
            // Получаем выручку через связь projects
            $revenue = $manager->projects()->sum('revenue_fact') ?? 0;
            return [
                'name' => $manager->fio ?? 'Неизвестный',
                'revenue' => $revenue
            ];
        })->filter(function($manager) {
            return $manager['revenue'] > 0;
        })->values();
    }

    private function getRevenueDynamics($period)
    {
        $dateFormat = $period === 'year' ? '%Y' : ($period === 'quarter' ? '%Y-%m' : '%Y-%m');

        return Project::selectRaw("DATE_FORMAT(start_date, '{$dateFormat}') as period, SUM(revenue_fact) as revenue")
            ->where('start_date', '>=', $this->getPeriodStart($period))
            ->groupBy('period')
            ->orderBy('period')
            ->get();
    }

    // Среднее время на этапах
    private function getStageDuration()
    {
        return ProjectChange::selectRaw('field_name, AVG(TIMESTAMPDIFF(DAY, created_at, updated_at)) as avg_duration')
            ->where('change_type', 'stage_change')
            ->groupBy('field_name')
            ->get();
    }

    public function getExtendedAnalytics()
    {
        $analytics = [
            'revenue_forecast' => $this->getRevenueForecast(),
            'stage_average_durations' => $this->getStageAverageDurations(),
            'success_rate' => $this->getProjectSuccessRate(),
            'top_performers' => $this->getTopPerformers(),
            'risk_projects' => $this->getRiskProjects(),
        ];

        return response()->json(['success' => true, 'data' => $analytics]);
    }

    private function getRevenueForecast()
    {
        $recentProjects = Project::where('start_date', '>=', Carbon::now()->subMonths(3))
            ->get();

        $avgCompletionRate = Project::whereNotNull('end_date')
            ->selectRaw('COUNT(*) * 100.0 / (SELECT COUNT(*) FROM projects) as completion_rate')
            ->value('completion_rate') ?? 0;

        $avgRevenue = Project::whereNotNull('revenue_fact')
            ->avg('revenue_fact') ?? 0;

        $activeProjectsCount = Project::where('is_active', true)->count();

        $forecast = ($activeProjectsCount * ($avgCompletionRate / 100) * $avgRevenue);

        return [
            'forecast_revenue' => round($forecast, 2),
            'confidence' => round($avgCompletionRate, 2),
            'active_projects' => $activeProjectsCount,
        ];
    }

    private function getStageAverageDurations()
    {
        $stages = ProjectStage::all();

        return $stages->map(function($stage) {
            $projects = Project::where('stage_id', $stage->id)->get();

            $avgDuration = 0;
            if ($projects->count() > 0) {
                $totalDays = 0;
                $count = 0;

                foreach ($projects as $project) {
                    if ($project->start_date) {
                        $days = $project->start_date->diffInDays(now());
                        $totalDays += $days;
                        $count++;
                    }
                }

                $avgDuration = $count > 0 ? $totalDays / $count : 0;
            }

            return [
                'stage' => $stage->name,
                'avg_duration' => round($avgDuration, 1),
                'projects_count' => $projects->count(),
            ];
        });
    }

    private function getProjectSuccessRate()
    {
        $totalProjects = Project::count();
        $completedProjects = Project::whereHas('stage', function($query) {
            $query->where('is_final', true);
        })->count();

        $successRate = $totalProjects > 0 ? ($completedProjects / $totalProjects) * 100 : 0;

        return [
            'success_rate' => round($successRate, 2),
            'total_projects' => $totalProjects,
            'completed_projects' => $completedProjects,
        ];
    }

    private function getTopPerformers()
    {
        $managers = User::whereIn('role', ['user', 'manager', 'admin'])->get();

        return $managers->map(function($manager) {
            $revenue = $manager->projects()->sum('revenue_fact') ?? 0;
            $projectsCount = $manager->projects()->count();

            return [
                'name' => $manager->fio ?? 'Неизвестный',
                'revenue' => $revenue,
                'projects' => $projectsCount,
                'avg_revenue' => $projectsCount > 0 ? round($revenue / $projectsCount, 2) : 0,
            ];
        })
        ->sortByDesc('revenue')
        ->take(5)
        ->values();
    }

    private function getRiskProjects()
    {
        return Project::where('is_active', true)
            ->with(['manager', 'service', 'stage'])
            ->get()
            ->filter(function($project) {
                $plannedDays = $project->start_date->diffInDays($project->end_date ?? now());
                $actualDays = $project->start_date->diffInDays(now());
                $progress = $project->end_date ? ($actualDays / $plannedDays) * 100 : 50;

                return $progress > 80 && $project->stage_id != ProjectStage::where('is_final', true)->first()->id ?? null;
            })
            ->take(10)
            ->values();
    }

    public function getProjectVisualIndicators()
    {
        $dateFrom = Carbon::now()->subDays(7);

        $newProjects = Project::where('created_at', '>=', $dateFrom)->count();

        $finalStage = ProjectStage::where('is_final', true)->first();
        $completedProjects = $finalStage
            ? Project::where('stage_id', $finalStage->id)
                ->where('updated_at', '>=', $dateFrom)
                ->count()
            : 0;

        $cancelledProjects = Project::where('is_active', false)
            ->where('updated_at', '>=', $dateFrom)
            ->count();

        return response()->json([
            'success' => true,
            'data' => [
                'new_projects' => $newProjects,
                'completed_projects' => $completedProjects,
                'cancelled_projects' => $cancelledProjects,
            ]
        ]);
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
}
