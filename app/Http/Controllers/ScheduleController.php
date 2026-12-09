<?php

namespace App\Http\Controllers;

use App\Models\schedule_corte\ScheduleDayKpi;
use App\Models\schedule_corte\ScheduleHeader;
use App\Models\schedule_corte\ScheduleModelWeek;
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
        $models = collect();

        if ($header) {
            $key = ['week_start' => $header->week_start->toDateString(), 'shift' => $header->shift, 'line' => $header->line];
            $days = ScheduleDayKpi::where($key)->orderBy('work_date')->get();
            $week = ScheduleWeekKpi::where($key)->first();
            $models = ScheduleModelWeek::where($key)->orderByDesc('plan_qty')->get();
        }

        return view('scheduler.corte', compact('headers', 'header', 'days', 'week', 'models', 'value', 'cat'));
    }
}
