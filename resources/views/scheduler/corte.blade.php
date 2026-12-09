@extends('layouts.main')

@section('contenido')
 <!-- Page Heading -->
 <div class="d-sm-flex align-items-center justify-content-between mb-4"> </div>
@php
  $dn = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'];
  $pct = fn ($v) => is_null($v) ? '–' : round($v * 100) . '%';
  $badge = fn ($v, $hasData = true) => (!$hasData || is_null($v)) ? 'text-bg-secondary'
      : ($v >= 0.98 ? 'text-bg-success' : ($v >= 0.95 ? 'text-bg-warning' : 'text-bg-danger'));
  $statusClass = ['GREEN' => 'text-bg-success', 'YELLOW' => 'text-bg-warning', 'RED' => 'text-bg-danger', 'SIN CAPTURA' => 'text-bg-secondary'];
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
    <h1 class="h3 mb-1">Cumplimiento del plan</h1>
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
  {{-- Indicadores de la semana --}}
  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Plan de la semana</div>
        <div class="fs-2 fw-bold">{{ number_format($week->total_plan ?? 0) }}</div>
        <div class="text-secondary small">piezas</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Real</div>
        <div class="fs-2 fw-bold">{{ number_format($week->total_actual ?? 0) }}</div>
        <div class="text-secondary small">{{ $pct($week->completion_pct ?? null) }} del plan</div>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Cumplimiento del plan</div>
        <div class="fs-2 fw-bold">{{ $pct($week->schedule_attainment ?? null) }}</div>
        <span class="badge {{ $statusClass[$week->status ?? 'SIN CAPTURA'] }}">{{ $week->status ?? 'SIN CAPTURA' }}</span>
      </div></div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="card h-100"><div class="card-body">
        <div class="text-secondary small">Horas ganadas</div>
        <div class="fs-2 fw-bold">{{ number_format($week->hours_earned ?? 0, 1) }}</div>
        <div class="text-secondary small">de {{ number_format($week->hours_required ?? 0, 1) }} requeridas</div>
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
            @foreach ($days as $d)
              <th>{{ $dn[$d->work_date->dayOfWeekIso - 1] }} {{ $d->work_date->format('d/m') }}</th>
            @endforeach
            <th>Semana</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($rowsDef as [$label, $key, $type])
            <tr>
              <th scope="row" class="text-start fw-normal">{{ $label }}</th>
              @foreach ($days->concat([$week]) as $c)
                @php $has = $c && $c->total_actual > 0; @endphp
                <td>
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

  {{-- Por modelo --}}
  <div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
      <span class="fw-semibold">Modelos de la semana</span>
      <input type="search" id="filtro-modelo" class="form-control form-control-sm w-auto" placeholder="Filtrar por modelo, cliente o familia">
    </div>
    <div class="table-responsive">
      <table class="table table-sm table-hover align-middle mb-0" id="tabla-modelos">
        <thead class="table-light">
          <tr>
            <th>Modelo</th><th>Cliente</th><th>Familia</th>
            <th class="text-end">Plan</th><th class="text-end">Real</th><th class="text-end">Avance</th>
            <th class="text-end">Ventas plan</th><th class="text-end">Ventas real</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($models as $m)
            <tr>
              <td>{{ $m->model_number }}</td>
              <td>{{ $m->customer ?: '–' }}</td>
              <td>{{ $m->planning_family ?: '–' }}</td>
              <td class="text-end">{{ number_format($m->plan_qty) }}</td>
              <td class="text-end">{{ number_format($m->actual_qty) }}</td>
              <td class="text-end"><span class="badge {{ $badge($m->attainment, $m->actual_qty > 0) }}">{{ $m->actual_qty > 0 ? $pct($m->attainment) : '–' }}</span></td>
              <td class="text-end">${{ number_format($m->sales_plan, 2) }}</td>
              <td class="text-end">${{ number_format($m->sales_actual, 2) }}</td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-secondary py-4">Esta semana no tiene modelos.</td></tr>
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