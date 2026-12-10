<?php

namespace App\Models\schedule_ensamble;

class ScheduleDayKpi extends ScheduleViewModel
{
    protected $table = 'vw_schedule_day_kpi';
    protected $casts = [
        'week_start' => 'date', 'work_date' => 'date',
        'total_plan' => 'float', 'total_actual' => 'float', 'completion_ratio' => 'float',
    ];
}
