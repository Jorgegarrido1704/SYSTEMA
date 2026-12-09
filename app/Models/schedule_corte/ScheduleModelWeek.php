<?php

namespace App\Models\schedule_corte;

class ScheduleModelWeek extends ScheduleViewModel
{
    protected $connection = 'schedule_ensamble';

    protected $table = 'vw_model_week';

    protected $casts = [
        'week_start' => 'date',
        'plan_qty' => 'float', 'actual_qty' => 'float',
        'sales_plan' => 'float', 'sales_actual' => 'float',
        'units_on_schedule' => 'float', 'attainment' => 'float',
    ];
}
