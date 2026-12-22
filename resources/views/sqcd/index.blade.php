@extends('layouts.main')

@section('contenido')
<style>
  #tablero .letra{width:64px;font-size:2.8rem;font-weight:700;color:#fff;background:#6c757d}
  #tablero .ok{background:#1e7e34!important;color:#fff}
  #tablero .mal{background:#c82333!important;color:#fff}
  #tablero .valor{font-size:1.4rem;font-weight:700}
  #tablero .cal{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;text-align:center}
  #tablero .cal span{background:#e9ecef;border-radius:3px;padding:2px}
</style>

<div id="tablero" data-url="{{ route('tablero.datos') }}">
  <div class="form-row align-items-end mb-3">
    <div class="col-md-3">
      <label for="fArea">Área</label>
      {{-- MODIFICABLE: las opciones llegan del controlador (areas) --}}
      <select id="fArea" class="form-control"><option>Todas</option></select>
    </div>
    <div class="col-md-3">
      {{-- MODIFICABLE: vacío = última fecha capturada --}}
      <label for="fFecha">Fecha</label>
      <input type="date" id="fFecha" class="form-control">
    </div>
    <div class="col-md-6">
      {{-- MODIFICABLE: botones para mostrar u ocultar cada sección --}}
      <div id="botones" class="text-md-right"></div>
    </div>
  </div>
  <div id="resumen" class="alert alert-secondary" role="status">Cargando…</div>

  <section data-seccion="Resultado del día">
    <h5>Resultado del día</h5>
    <div class="row" id="sqcd"></div>
  </section>

  <section data-seccion="Almacén, Mantto. y OEE">
    <h5>Almacén, Mantenimiento y OEE</h5>
    <div class="row" id="operacion"></div>
  </section>

  <section data-seccion="Calendario">
    <h5 id="mes">Calendario SQCD del mes</h5>
    <div class="row" id="calendario"></div>
  </section>

  <section data-seccion="Tendencias">
    <h5>Tendencia de las últimas 20 fechas</h5>
    <div class="row">
      @foreach (['gS' => 'S: accidentes y hallazgos', 'gQ' => 'Q: FTQ', 'gC' => 'C: scrap vs meta (MXN)', 'gD' => 'D: adherencia y embarques'] as $id => $titulo)
        <div class="col-lg-6 mb-4">
          <div class="card card-body">
            <h6>{{ $titulo }}</h6>
            <div style="height:220px"><canvas id="{{ $id }}"></canvas></div>
          </div>
        </div>
      @endforeach
    </div>
  </section>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script src="{{ asset('js/tablero.js') }}"></script>
@endsection
