<?php

namespace App\Models\schedule_corte;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** PK compuesta (line_id, work_date): úsalo para insertar y leer; para actualizar usa where()->update(). */
class ScheduleDaily extends Model
{
    protected $connection = 'schedule_ensamble';

    protected $table = 'schedule_daily';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = [
        'work_date' => 'date', 'plan_qty' => 'float', 'sales_plan' => 'float',
        'actual_qty' => 'float', 'sales_actual' => 'float',
    ];

    public function line(): BelongsTo
    {
        return $this->belongsTo(ScheduleLine::class, 'line_id', 'line_id');
    }
}
