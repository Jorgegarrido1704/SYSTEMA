<?php

namespace App\Http\Controllers;

use App\Models\schedule_corte\ScheduleDayKpi;
use App\Models\schedule_corte\ScheduleHeader;
use App\Models\schedule_corte\ScheduleLine;
use App\Models\schedule_corte\ScheduleWeekKpi;
use App\Models\schedule_ensamble\ScheduleDayKpi as EnsambleDayKpi;
use App\Models\schedule_ensamble\ScheduleHeader as EnsambleHeader;
use App\Models\schedule_ensamble\ScheduleLine as EnsambleLine;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class ScheduleController extends Controller
{
    public function schedule_ensamble(Request $request)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($value == null) {
            return redirect()->route('login');
        }

        $headers = ScheduleHeader::orderByDesc('week_start')->orderBy('shift')->orderBy('line')->get();
        $header = $this->pickHeader($request, $headers);

        $days = collect();
        $week = null;
        $day = null;
        $selected = 'all';
        $lines = collect();
        $dates = collect();

        if ($header) {
            $key = ['week_start' => $header->week_start->toDateString(), 'shift' => $header->shift, 'line' => $header->line];

            $days = ScheduleDayKpi::where($key)->orderBy('work_date')->get()
                ->keyBy(fn ($d) => $d->work_date->toDateString());
            $week = ScheduleWeekKpi::where($key)->first();

            $selected = $this->pickDay($request, $days);
            $day = $selected === 'all' ? null : $days[$selected];

            $lines = ScheduleLine::where('schedule_id', $header->schedule_id)
                ->orderBy('row_no')->with('daily')->get();
            $dates = $this->weekDates($header);
        }

        return view('scheduler.corte', compact('headers', 'header', 'days', 'week', 'day', 'selected', 'lines', 'dates', 'value', 'cat'));
    }

    public function schedule_corte(Request $request)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($value == null) {
            return redirect()->route('login');
        }
        $headers = EnsambleHeader::orderByDesc('week_start')->orderBy('shift')->orderBy('line')->get();
        $header = $this->pickHeader($request, $headers);

        $days = collect();
        $week = null;
        $day = null;
        $selected = 'all';
        $lines = collect();
        $dates = collect();

        if ($header) {
            $key = ['week_start' => $header->week_start->toDateString(), 'shift' => $header->shift, 'line' => $header->line];

            $days = EnsambleDayKpi::where($key)->orderBy('work_date')->get()
                ->keyBy(fn ($d) => $d->work_date->toDateString());

            // Ensamble no tiene vista semanal: se suma de los días.
            $plan = $days->sum('total_plan');
            $actual = $days->sum('total_actual');
            $week = (object) [
                'total_plan' => $plan,
                'total_actual' => $actual,
                'completion_ratio' => $plan > 0 ? round($actual / $plan, 4) : null,
            ];

            $selected = $this->pickDay($request, $days);
            $day = $selected === 'all' ? null : $days[$selected];

            $lines = EnsambleLine::where('schedule_id', $header->schedule_id)
                ->orderBy('row_no')->with('daily')->get();
            $dates = $this->weekDates($header);
        }

        // Vista pendiente: schedule.ensamble
        return view('scheduler.ensamble', compact('headers', 'header', 'days', 'week', 'day', 'selected', 'lines', 'dates', 'value', 'cat'));
    }

    private function pickHeader(Request $request, Collection $headers)
    {
        return $request->filled('schedule')
            ? $headers->firstWhere('schedule_id', (int) $request->schedule)
            : $headers->first();
    }

    /** ?day=YYYY-MM-DD o ?day=all. Por omisión: hoy, si está en la semana; si no, el último día con captura; si no, el primero. */
    private function pickDay(Request $request, Collection $days): string
    {
        $selected = $request->query('day');
        if ($selected === 'all' || $days->has($selected)) {
            return $selected;
        }

        return $days->has(today()->toDateString())
            ? today()->toDateString()
            : ($days->filter(fn ($d) => $d->total_actual > 0)->keys()->last() ?? $days->keys()->first() ?? 'all');
    }

    private function weekDates($header): Collection
    {
        return collect(range(0, 5))->map(fn ($i) => $header->week_start->copy()->addDays($i));
    }
}
