<?php

namespace App\Models\schedule_corte;

use Illuminate\Database\Eloquent\Model;

/** Base para modelos que leen una vista de MySQL/MariaDB (solo lectura). */
abstract class ScheduleViewModel extends Model
{
    protected $connection = 'schedule_ensamble';

    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    public function save(array $options = []): bool
    {
        throw new \LogicException(static::class.' es una vista de solo lectura.');
    }
}
