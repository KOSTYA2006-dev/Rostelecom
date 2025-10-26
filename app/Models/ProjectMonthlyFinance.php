<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMonthlyFinance extends Model
{
    protected $fillable = [
        'project_id',
        'month',
        'year',
        'revenue',
        'costs',
    ];

    protected $casts = [
        'revenue' => 'decimal:2',
        'costs' => 'decimal:2',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getProfitAttribute()
    {
        return $this->revenue - $this->costs;
    }
}
