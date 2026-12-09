<?php

namespace App\Models\schedule_corte;

class ScheduleWeekKpi extends ScheduleViewModel
{
    protected $connection = 'schedule_ensamble';

    protected $table = 'vw_schedule_week_kpi';

    protected $casts = [
        'week_start' => 'date',
        'total_plan' => 'float', 'total_actual' => 'float',
        'total_sales_plan' => 'float', 'total_sales_actual' => 'float',
        'completion_pct' => 'float', 'schedule_attainment' => 'float',
        'hours_required' => 'float', 'hours_earned' => 'float',
    ];
}
