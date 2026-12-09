<?php

namespace App\Http\Controllers;

use App\Models\schedule_corte\ScheduleDayKpi;
use App\Models\schedule_corte\ScheduleHeader;
use App\Models\schedule_corte\ScheduleLine;
use App\Models\schedule_corte\ScheduleWeekKpi;
use Illuminate\Http\Request;

// Ruta: Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
class ScheduleController extends Controller
{
    public function schedule_corte(Request $request)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($value == null) {
            return redirect()->route('login');
        }
        $headers = ScheduleHeader::orderByDesc('week_start')->orderBy('shift')->orderBy('line')->get();
        $header = $request->filled('schedule')
            ? $headers->firstWhere('schedule_id', (int) $request->schedule)
            : $headers->first();

        $days = collect();
        $week = null;
        $day = null;
        $selected = 'all';
        $lines = collect();
        $dates = collect();

        if ($header) {
            $key = ['week_start' => $header->week_start->toDateString(), 'shift' => $header->shift, 'line' => $header->line];

            // KPIs por día, indexados por fecha (YYYY-MM-DD)
            $days = ScheduleDayKpi::where($key)->orderBy('work_date')->get()
                ->keyBy(fn ($d) => $d->work_date->toDateString());
            $week = ScheduleWeekKpi::where($key)->first();

            // Día elegido (?day=2026-12-09 o ?day=all). Por omisión: hoy, si está en la semana;
            // si no, el último día con captura; si no, el primero.
            $selected = $request->query('day');
            if ($selected !== 'all' && ! $days->has($selected)) {
                $selected = $days->has(today()->toDateString())
                    ? today()->toDateString()
                    : ($days->filter(fn ($d) => $d->total_actual > 0)->keys()->last() ?? $days->keys()->first() ?? 'all');
            }
            $day = $selected === 'all' ? null : $days[$selected];

            // Matriz modelo x día, en el mismo orden que el Excel (Lun a Sáb)
            $lines = ScheduleLine::where('schedule_id', $header->schedule_id)
                ->orderBy('row_no')->with('daily')->get();
            $dates = collect(range(0, 5))->map(fn ($i) => $header->week_start->copy()->addDays($i));
        }

        return view('scheduler.corte', compact('headers', 'header', 'days', 'week', 'day', 'selected', 'lines', 'dates', 'value', 'cat'));

    }
}
