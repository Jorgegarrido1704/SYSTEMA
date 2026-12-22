(() => {
  const root = document.getElementById('tablero');
  const $ = id => document.getElementById(id);
  const graficas = {};

  // MODIFICABLE: clave donde el navegador recuerda las secciones ocultas
  const CLAVE = 'tablero.ocultas';

  // MODIFICABLE: formatos (las proporciones llegan como 0.98 = 98%)
  const num = v => v == null ? '—' : Number(v).toLocaleString('es-MX');
  const pct = v => v == null ? '—' : (v * 100).toFixed(1) + '%';
  const mxn = v => v == null ? '—' : '$' + num(v);

  // Reglas: true = en meta, false = fuera, null = sin datos
  const min = (v, m) => v == null ? true : v >= m;
  const max = (v, m) => v == null ? true : v <= m;
  const regla = (hay, ok) => hay ? ok : null;
  const estados = (d, m) => {
    const hay = d.capturas > 0;
    return {
      S: regla(hay, d.acc <= m.accidentes),
      Q: regla(hay, d.quejas <= m.quejas && min(d.ftq, m.ftq)),
      C: regla(hay, d.scrap <= m.scrapArea * d.capturas),
      D: regla(hay, min(d.adh, m.adherencia) && min(d.otd, m.embarques))
    };
  };
  const clase = ok => ok === null ? '' : ok ? 'ok' : 'mal';
  const texto = ok => ok === null ? 'Sin datos' : ok ? 'En meta' : 'Fuera de meta';

  // Cada fila: [etiqueta, valor, meta]
  const tarjeta = (letra, titulo, ok, filas, col) => `
    <div class="${col} mb-3"><div class="card h-100 flex-row">
      <div style="${letra.length > 1 ? 'font-size:1.4rem' : ''}" class="letra ${clase(ok)} d-flex align-items-center justify-content-center">${letra}</div>
      <div class="card-body p-2">
        <h6 class="font-weight-bold">${titulo} <small>(${texto(ok)})</small></h6>
        ${filas.map(([e, v, meta]) => `
          <div class="d-flex justify-content-between align-items-center border-top">
            <div>${e}${meta ? `<small class="d-block text-muted">Meta ${meta}</small>` : ''}</div>
            <div class="valor">${v}</div>
          </div>`).join('')}
      </div></div></div>`;

  function pintarDia(d, m) {
    const e = estados(d, m), col = 'col-md-6 col-xl-3';
    $('sqcd').innerHTML =
      tarjeta('S', 'Seguridad', e.S, [['Accidentes', num(d.acc), m.accidentes], ['Hallazgos', num(d.hallazgos)]], col) +
      tarjeta('Q', 'Calidad', e.Q, [['FTQ', pct(d.ftq), '≥ ' + pct(m.ftq)], ['Quejas de cliente', num(d.quejas), m.quejas]], col) +
      tarjeta('C', 'Costo', e.C, [['Scrap (MXN)', mxn(d.scrap), '≤ ' + mxn(m.scrapArea * d.capturas)], ['Horas extra', num(d.hx)]], col) +
      tarjeta('D', 'Entrega', e.D, [
        ['Adherencia al plan', pct(d.adh), '≥ ' + pct(m.adherencia)],
        ['Adherencia Corte', pct(d.adhCorte), '≥ ' + pct(m.adherencia)],
        ['Embarques a tiempo', pct(d.otd), '≥ ' + pct(m.embarques)],
        ['Atraso (pzas)', num(d.atraso)]], col);

    const hay = (...v) => v.some(x => x != null);
    const oee = [d.oeeCorte, d.oeeCorte2, d.oleEns, d.oleEns2];
    $('operacion').innerHTML =
      tarjeta('A', 'Almacén', regla(hay(d.kits, d.confInv), min(d.kits, m.kits) && min(d.confInv, m.confInv)), [
        ['Semanas de kits completos', num(d.kits), '≥ ' + m.kits],
        ['Confiabilidad de inventario', pct(d.confInv), '≥ ' + pct(m.confInv)]], 'col-lg-4') +
      tarjeta('M', 'Mantenimiento', regla(hay(d.tm, d.pm), max(d.tm, m.tiempoMuerto) && min(d.pm, m.preventivo)), [
        ['Tiempo muerto (h)', num(d.tm), '≤ ' + m.tiempoMuerto],
        ['Preventivo', pct(d.pm), '≥ ' + pct(m.preventivo)]], 'col-lg-4') +
      tarjeta('OEE', 'OEE / OLE', regla(hay(...oee), min(d.oeeCorte, m.oee) && min(d.oeeCorte2, m.oee) && min(d.oleEns, m.ole) && min(d.oleEns2, m.ole)), [
        ['OEE Corte 1T', pct(d.oeeCorte), '≥ ' + pct(m.oee)], ['OEE Corte 2T', pct(d.oeeCorte2), '≥ ' + pct(m.oee)],
        ['OLE Ensamble 1T', pct(d.oleEns), '≥ ' + pct(m.ole)], ['OLE Ensamble 2T', pct(d.oleEns2), '≥ ' + pct(m.ole)]], 'col-lg-4');

    const en = Object.values(e).filter(Boolean).length;
    $('resumen').textContent = d.capturas > 0
      ? `${en} de 4 letras quedaron en meta.`
      : 'Sin capturas para esta área y fecha. Registre el día o elija otra fecha.';
  }

  function pintarCalendario(historial, m, fecha) {
    const [a, mes] = fecha.split('-').map(Number);
    const inicio = (new Date(a, mes - 1, 1).getDay() + 6) % 7; // semana inicia lunes
    const dias = new Date(a, mes, 0).getDate();
    const porFecha = Object.fromEntries(historial.map(h => [h.fecha, estados(h, m)]));
    $('mes').textContent = 'Calendario SQCD: ' + new Date(a, mes - 1).toLocaleDateString('es-MX', { month: 'long', year: 'numeric' });
    $('calendario').innerHTML = ['S', 'Q', 'C', 'D'].map(l => {
      let celdas = ['L', 'M', 'M', 'J', 'V', 'S', 'D'].map(x => `<b>${x}</b>`).join('') + '<i></i>'.repeat(inicio);
      for (let n = 1; n <= dias; n++) {
        const f = `${a}-${String(mes).padStart(2, '0')}-${String(n).padStart(2, '0')}`;
        const ok = porFecha[f]?.[l] ?? null;
        celdas += `<span class="${clase(ok)}" title="${texto(ok)}">${n}</span>`;
      }
      return `<div class="col-6 col-xl-3 mb-3"><b>${l}</b><div class="cal">${celdas}</div></div>`;
    }).join('');
  }

  function grafica(id, labels, series) {
    graficas[id]?.destroy();
    graficas[id] = new Chart($(id), {
      data: {
        labels,
        // MODIFICABLE: colores y tipo de cada serie
        datasets: series.map(([label, data, color, type = 'line']) =>
          ({ label, data, type, borderColor: color, backgroundColor: color }))
      },
      options: { maintainAspectRatio: false }
    });
  }

  function pintarTendencias(historial, m) {
    const h = historial.slice(-20); // MODIFICABLE: número de fechas
    const x = h.map(r => r.fecha.slice(5));
    const c = k => h.map(r => r[k]);
    const p = k => h.map(r => r[k] == null ? null : +(r[k] * 100).toFixed(1));
    grafica('gS', x, [['Accidentes', c('acc'), '#c82333', 'bar'], ['Hallazgos', c('hallazgos'), '#6c757d', 'bar']]);
    grafica('gQ', x, [['FTQ %', p('ftq'), '#0072BA'], ['Meta %', h.map(() => m.ftq * 100), '#c82333']]);
    grafica('gC', x, [['Scrap', c('scrap'), '#0072BA', 'bar'], ['Meta', h.map(r => m.scrapArea * r.capturas), '#c82333']]);
    grafica('gD', x, [['Adherencia %', p('adh'), '#0072BA'], ['Adherencia Corte %', p('adhCorte'), '#6c757d'], ['Embarques %', p('otd'), '#1e7e34']]);
  }

  async function cargar() {
    const q = new URLSearchParams({ area: $('fArea').value, fecha: $('fFecha').value });
    try {
      const res = await fetch(`${root.dataset.url}?${q}`, { headers: { Accept: 'application/json' } });
      if (!res.ok) throw new Error(res.status);
      const j = await res.json();
      if ($('fArea').options.length === 1) j.areas.forEach(a => $('fArea').add(new Option(a)));
      pintarDia(j.dia, j.metas);
      pintarCalendario(j.historial, j.metas, j.fecha);
      pintarTendencias(j.historial, j.metas);
    } catch (err) {
      console.error(err);
      $('resumen').textContent = `No se pudo cargar el tablero. Error: ${err.message}. Dirección consultada: ${root.dataset.url}`;
    }
  }

  function prepararBotones() {
    let ocultas = [];
    try { ocultas = JSON.parse(localStorage.getItem(CLAVE)) || []; } catch (e) {}
    root.querySelectorAll('[data-seccion]').forEach(sec => {
      const nombre = sec.dataset.seccion;
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = nombre;
      const aplicar = oculta => {
        sec.hidden = oculta;
        b.className = `btn btn-sm mr-1 mb-1 ${oculta ? 'btn-outline-primary' : 'btn-primary'}`;
        b.setAttribute('aria-pressed', !oculta);
      };
      aplicar(ocultas.includes(nombre));
      b.onclick = () => {
        aplicar(!sec.hidden);
        const lista = [...root.querySelectorAll('[data-seccion][hidden]')].map(s => s.dataset.seccion);
        try { localStorage.setItem(CLAVE, JSON.stringify(lista)); } catch (e) {}
      };
      $('botones').appendChild(b);
    });
  }

  prepararBotones();
  $('fArea').onchange = $('fFecha').onchange = cargar;
  cargar();
})();
