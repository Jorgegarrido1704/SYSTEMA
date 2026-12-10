<?php

namespace App\Models\schedule_ensamble;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScheduleLine extends Model
{
    protected $connection = 'schedule_ensamble';
    protected $table = 'schedule_line';
    protected $primaryKey = 'line_id';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['standard_pack_qty' => 'float', 'adjusted_rate' => 'float'];

    public function header(): BelongsTo
    {
        return $this->belongsTo(ScheduleHeader::class, 'schedule_id', 'schedule_id');
    }

    public function daily(): HasMany
    {
        return $this->hasMany(ScheduleDaily::class, 'line_id', 'line_id');
    }
}
