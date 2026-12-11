<?php

namespace App\Models\schedule_ensamble;

use App\Models\listasDeCorte;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** PK compuesta (line_id, work_date): úsalo para insertar y leer; para actualizar usa where()->update(). */
class ScheduleDaily extends Model
{
    protected $connection = 'schedule_ensamble';

    protected $table = 'schedule_daily';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $guarded = [];

    protected $casts = ['work_date' => 'date', 'plan_qty' => 'float', 'actual_qty' => 'float'];

    public function line(): BelongsTo
    {
        return $this->belongsTo(ScheduleLine::class, 'line_id', 'line_id');
    }

    public function cortes(): HasMany
    {
        return $this->hasMany(listasDeCorte::class, 'pn', 'model_number');
    }

    public function scopeDataPerDate($query, $fecha)
    {
        return $query->where('work_date', $fecha);
    }
}
