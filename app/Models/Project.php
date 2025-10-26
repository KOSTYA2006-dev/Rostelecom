<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'client_inn',
        'client_name',
        'manager_id',
        'service_id',
        'stage_id',
        'revenue_plan',
        'revenue_fact',
        'costs',
        'start_date',
        'end_date',
        'description',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'revenue_plan' => 'decimal:2',
        'revenue_fact' => 'decimal:2',
        'costs' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function stage()
    {
        return $this->belongsTo(ProjectStage::class, 'stage_id');
    }

    public function changes()
    {
        return $this->hasMany(ProjectChange::class);
    }

    public function monthlyFinances()
    {
        return $this->hasMany(ProjectMonthlyFinance::class);
    }

    public function getRevenueDifferenceAttribute()
    {
        return $this->revenue_fact - $this->revenue_plan;
    }

    public function getProfitAttribute()
    {
        return $this->revenue_fact - $this->costs;
    }

    public function getDurationAttribute()
    {
        if ($this->end_date) {
            return $this->start_date->diffInDays($this->end_date);
        }
        return $this->start_date->diffInDays(now());
    }
}