@extends('layouts.main')

@section('contenido')
 <!-- Page Heading -->
 <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>
{{-- Solo contenido: pégalo dentro de tu @section('content') --}}
@php
  $dn = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
  $pct = fn ($v) => is_null($v) ? '–' : round($v * 100) . '%';
  $badge = fn ($v, $hasData = true) => (!$hasData || is_null($v)) ? 'text-bg-secondary'
      : ($v >= 0.98 ? 'text-bg-success' : ($v >= 0.95 ? 'text-bg-warning' : 'text-bg-danger'));
  $statusClass = ['GREEN' => 'text-bg-success', 'YELLOW' => 'text-bg-warning', 'RED' => 'text-bg-danger', 'SIN CAPTURA' => 'text-bg-secondary'];
  $cur = $day ?? $week;
  $statusOf = fn ($c) => $c->total_actual == 0 ? 'SIN CAPTURA'
      : ($c->schedule_attainment >= 0.98 ? 'GREEN' : ($c->schedule_attainment >= 0.95 ? 'YELLOW' : 'RED'));
  $st = $cur ? $statusOf($cur) : 'SIN CAPTURA';
  $rowsDef = [
    ['Plan', 'total_plan', 'n'],
    ['Real', 'total_actual', 'n'],
    ['Diferencia', 'shift_status', 'n'],
    ['Completado', 'completion_pct', 'p'],
    ['Unidades en horario', 'units_on_schedule', 'n'],
    ['Cumplimiento del plan', 'schedule_attainment', 'p'],
    ['Precisión', 'completion_accuracy', 'p'],
    ['Horas requeridas', 'hours_required', 'h'],
    ['Horas ganadas', 'hours_earned', 'h'],
  ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
  <div>
    <h1 class="h3 mb-1">Cumplimiento del plan Ensamble</h1>
    @if ($header)
      <p class="text-secondary mb-0">
        Supervisor: {{ $header->supervisor ?: '–' }}.
        Cargado el {{ $header->loaded_at->format('d/m/Y H:i') }} desde {{ $header->source_sheet ?: $header->source_file }}.
      </p>
    @endif
  </div>

  <form method="get" class="d-flex align-items-end gap-2">
    <div>
      <label for="schedule" class="form-label mb-1">Semana</label>
      <select id="schedule" name="schedule" class="form-select" onchange="this.form.submit()">
        @foreach ($headers as $h)
          <option value="{{ $h->schedule_id }}" @selected($header && $h->schedule_id === $header->schedule_id)>{{ $h->label }}</option>
        @endforeach
      </select>
    </div>
  </form>
</div>

@if (!$header)
  <div class="alert alert-info">Aún no hay semanas cargadas. Importa un Excel para ver el plan.</div>
@else
  {{-- Selector de día --}}
  <ul class="nav nav-pills mb-4">
    <li class="nav-item">
      <a class="nav-link {{ $selected === 'all' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['day' => 'all']) }}">Semana</a>
    </li>
    @foreach ($days as $k => $d)
      <li class="nav-item">
        <a class="nav-link {{ $selected === $k ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['day' => $k]) }}">{{ $dn[$d->work_date->dayOfWeekIso - 1] }} {{ $d->work_date->format('d/m') }}</a>
      </li>
    @endforeach
  </ul>

  {{-- Indicadores del día (o de la semana) --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">{{ $day ? 'Plan del día' : 'Plan de la semana' }}</div>
        <div class="fs-2 fw-bold">{{ number_format($cur->total_plan ?? 0) }}</div>
        <div class="text-secondary small">piezas</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Real</div>
        <div class="fs-2 fw-bold">{{ number_format($cur->total_actual ?? 0) }}</div>
        <div class="text-secondary small">{{ $pct($cur->completion_pct ?? null) }} del plan</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Cumplimiento del plan</div>
        <div class="fs-2 fw-bold">{{ $pct($cur->schedule_attainment ?? null) }}</div>
        <span class="badge {{ $statusClass[$st] }}">{{ $st }}</span>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Horas ganadas</div>
        <div class="fs-2 fw-bold">{{ number_format($cur->hours_earned ?? 0, 1) }}</div>
        <div class="text-secondary small">de {{ number_format($cur->hours_required ?? 0, 1) }} requeridas</div>
      </div></div>
    </div>
  </div>

  {{-- Resumen por día --}}
  <div class="card mb-4">
    <div class="card-header fw-semibold">Resumen por día</div>
    <div class="table-responsive">
      <table class="table table-sm table-hover align-middle text-end mb-0">
        <thead class="table-light">
          <tr>
            <th class="text-start"></th>
            @foreach ($days as $k => $d)
              <th @class(['table-active' => $selected === $k])>{{ $dn[$d->work_date->dayOfWeekIso - 1] }} {{ $d->work_date->format('d/m') }}</th>
            @endforeach
            <th>Semana</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($rowsDef as [$label, $key, $type])
            <tr>
              <th scope="row" class="text-start fw-normal">{{ $label }}</th>
              @foreach ($days->concat([$week]) as $k => $c)
                @php $has = $c && $c->total_actual > 0; @endphp
                <td @class(['table-active' => $selected === $k])>
                  @if (!$c) –
                  @elseif ($type === 'p')
                    <span class="badge {{ $badge($c->$key, $has) }}">{{ $has ? $pct($c->$key) : '–' }}</span>
                  @elseif ($type === 'h') {{ number_format($c->$key, 1) }}
                  @else {{ number_format($c->$key) }} @endif
                </td>
              @endforeach
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

  {{-- Matriz por modelo y día (como el Excel) --}}
  <style>
    #tabla-modelos { font-size: .8rem; }
    #tabla-modelos th, #tabla-modelos td { white-space: nowrap; }
    #tabla-modelos .sticky-1 { position: sticky; left: 0; min-width: 120px; max-width: 120px; background: #fff; z-index: 1; }
    #tabla-modelos .sticky-2 { position: sticky; left: 120px; min-width: 170px; max-width: 170px; overflow: hidden; text-overflow: ellipsis; background: #fff; z-index: 1; }
    #tabla-modelos thead .sticky-1, #tabla-modelos thead .sticky-2 { background: #f8f9fa; z-index: 3; }
    #tabla-modelos .cell-empty { background: #e9ecef; }
  </style>

  <div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span class="fw-semibold">Modelos por día</span>
      <input type="search" id="filtro-modelo" class="form-control form-control-sm w-auto" placeholder="Filtrar por modelo, cliente o familia">
    </div>
    <div class="table-responsive" style="max-height: 75vh;">
      <table class="table table-sm table-bordered align-middle mb-0" id="tabla-modelos">
        <thead class="table-light">
          <tr>
            <th rowspan="2" class="sticky-1">Modelo</th>
            <th rowspan="2" class="sticky-2">Cliente</th>
            <th rowspan="2">Familia</th>
            <th rowspan="2" class="text-end">Precio</th>
            <th rowspan="2" class="text-end">Tarifa u/h</th>
            @foreach ($dates as $dt)
              <th colspan="4" @class(['text-center', 'table-active' => $selected === $dt->toDateString()])>{{ $dn[$dt->dayOfWeekIso - 1] }} {{ $dt->format('d/m') }}</th>
            @endforeach
            <th colspan="2" class="text-center">Semana</th>
          </tr>
          <tr>
            @foreach ($dates as $dt)
              <th class="text-end">Plan</th><th class="text-end">Ventas plan</th><th class="text-end">Real</th><th class="text-end">Ventas real</th>
            @endforeach
            <th class="text-end">Plan</th><th class="text-end">Real</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($lines as $l)
            @php
              $byDate = $l->daily->keyBy(fn ($x) => $x->work_date->toDateString());
              $tp = $l->daily->sum('plan_qty');
              $ta = $l->daily->sum('actual_qty');
            @endphp
            <tr>
              <td class="sticky-1 fw-semibold">{{ $l->model_number }}</td>
              <td class="sticky-2" title="{{ $l->customer }}">{{ $l->customer ?: '–' }}</td>
              <td>{{ $l->planning_family ?: '–' }}</td>
              <td class="text-end">{{ $l->sales_price !== null ? '$' . number_format($l->sales_price, 2) : '–' }}</td>
              <td class="text-end">{{ $l->adjusted_rate !== null ? rtrim(rtrim(number_format($l->adjusted_rate, 2), '0'), '.') : '–' }}</td>
              @foreach ($dates as $dt)
                @php $x = $byDate[$dt->toDateString()] ?? null; @endphp
                @if (!$x)
                  <td colspan="4" class="cell-empty"></td>
                @else
                  @php
                    // Hoy y días futuros sin captura no se pintan como atraso.
                    $pending = $dt->gte(today()) && $x->actual_qty == 0;
                    $cls = $pending ? '' : ($x->actual_qty > $x->plan_qty ? 'table-warning'
                        : ($x->actual_qty < $x->plan_qty ? 'table-danger' : 'table-success'));
                  @endphp
                  <td class="text-end {{ !$pending && $x->actual_qty < $x->plan_qty ? 'text-danger' : '' }}">{{ number_format($x->plan_qty) }}</td>
                  <td class="text-end">${{ number_format($x->sales_plan, 2) }}</td>
                  <td class="text-end {{ $cls }}">{{ number_format($x->actual_qty) }}</td>
                  <td class="text-end">{{ $x->actual_qty > 0 ? '$' . number_format($x->sales_actual, 2) : '' }}</td>
                @endif
              @endforeach
              <td class="text-end fw-semibold">{{ number_format($tp) }}</td>
              <td class="text-end fw-semibold">{{ number_format($ta) }}</td>
            </tr>
          @empty
            <tr><td colspan="{{ 5 + $dates->count() * 4 + 2 }}" class="text-center text-secondary py-4">Esta semana no tiene modelos.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <script>
    document.getElementById('filtro-modelo').addEventListener('input', e => {
      const t = e.target.value.toLowerCase();
      document.querySelectorAll('#tabla-modelos tbody tr').forEach(r => r.hidden = !r.textContent.toLowerCase().includes(t));
    });
  </script>
@endif

@endsection
