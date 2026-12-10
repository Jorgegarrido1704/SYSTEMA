<?php

namespace App\Models\schedule_ensamble;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduleHeader extends Model
{
    protected $connection = 'schedule_ensamble';
    protected $table = 'schedule_header';
    protected $primaryKey = 'schedule_id';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['week_start' => 'date', 'loaded_at' => 'datetime'];

    public function lines(): HasMany
    {
        return $this->hasMany(ScheduleLine::class, 'schedule_id', 'schedule_id');
    }

    public function getLabelAttribute(): string
    {
        return $this->week_start->format('d/m/Y') . ' - Turno ' . $this->shift . ($this->line ? ' - ' . $this->line : '');
    }
}
