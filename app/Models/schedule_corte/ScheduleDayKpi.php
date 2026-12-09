<?php

namespace App\Models\schedule_corte;

class ScheduleDayKpi extends ScheduleViewModel
{
    protected $connection = 'schedule_ensamble';

    protected $table = 'vw_schedule_day_kpi';

    protected $casts = [
        'week_start' => 'date', 'work_date' => 'date',
        'total_plan' => 'float', 'total_actual' => 'float',
        'total_sales_plan' => 'float', 'total_sales_actual' => 'float',
        'shift_status' => 'float', 'completion_pct' => 'float', 'units_on_schedule' => 'float',
        'schedule_attainment' => 'float', 'completion_accuracy' => 'float',
        'hours_required' => 'float', 'hours_earned' => 'float',
    ];
}
