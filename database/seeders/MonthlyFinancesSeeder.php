<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectMonthlyFinance;
use Carbon\Carbon;

class MonthlyFinancesSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();
        
        foreach ($projects as $project) {
            $months = [
                'Январь', 'Февраль', 'Март', 'Апрель', 'Май', 'Июнь',
                'Июль', 'Август', 'Сентябрь', 'Октябрь', 'Ноябрь', 'Декабрь'
            ];
            
            $startDate = $project->start_date ?? Carbon::now()->subMonths(3);
            $endDate = $project->end_date ?? Carbon::now();
            
            $revenuePerMonth = $project->revenue_fact / max(1, $startDate->diffInMonths($endDate) + 1);
            $costsPerMonth = $project->costs / max(1, $startDate->diffInMonths($endDate) + 1);
            
            foreach ($months as $monthIndex => $monthName) {
                $currentDate = Carbon::create($startDate->year, $monthIndex + 1, 1);
                
                if ($currentDate >= $startDate && $currentDate <= $endDate) {
                    ProjectMonthlyFinance::create([
                        'project_id' => $project->id,
                        'month' => $monthName,
                        'year' => $currentDate->year,
                        'revenue' => $revenuePerMonth,
                        'costs' => $costsPerMonth,
                    ]);
                }
            }
        }
    }
}
