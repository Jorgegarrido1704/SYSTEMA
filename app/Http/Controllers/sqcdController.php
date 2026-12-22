<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class sqcdController extends Controller
{
    public function index_sqcd(juntasController $juntasController)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($value == null) {
            return redirect()->route('login');
        }
        // Se extrae la información de la tabla juntas para el dashboard de RH
        $informacion_rhDasboard_juntasController = $juntasController->rhDashBoard()->getData();
        $disaaccidentes = $informacion_rhDasboard_juntasController['withoutAccidents'];

        return view('sqcd.index', [
            'disaaccidentes' => $disaaccidentes,
            'value' => $value,
            'cat' => $cat,
        ]);

    }

    public function datos(Request $request)
    {
        $area  = $request->query('area', 'Todas');
        $fecha = $request->query('fecha') ?: '2026-11-20'; // MODIFICABLE: usar la última fecha de la BD

        // MODIFICABLE: metas (hoja Metas; son valores de ejemplo)
        $metas = [
            'accidentes' => 0, 'quejas' => 0, 'ftq' => 0.98, 'scrapArea' => 1500,
            'adherencia' => 0.95, 'embarques' => 0.98, 'kits' => 4, 'confInv' => 0.98,
            'tiempoMuerto' => 6, 'preventivo' => 0.95, 'oee' => 0.85, 'ole' => 0.85,
        ];

        // MODIFICABLE: datos de EJEMPLO. Reemplazar por la consulta a la BD,
        // filtrando por $area y $fecha. Sin capturas: 'capturas' => 0 y null en lo demás.
        $dia = [
            'capturas' => 4, 'acc' => 0, 'hallazgos' => 4, 'ftq' => 0.9846, 'quejas' => 0,
            'scrap' => 2460, 'hx' => 16, 'adh' => 1.0086, 'adhCorte' => 1.0131, 'otd' => 1,
            'atraso' => 5, 'kits' => 2.3, 'confInv' => 0.985, 'tm' => 4.2, 'pm' => 0.96,
            'oeeCorte' => 0.847, 'oleEns' => 0.838, 'oeeCorte2' => 0.831, 'oleEns2' => 0.835,
        ];

        // Historial de ejemplo: días hábiles hasta $fecha (mínimo 20 para las gráficas)
        $historial = [];
        $f = Carbon::parse($fecha);
        for ($i = 0; count($historial) < 20; $i++, $f->subDay()) {
            if ($f->isWeekend()) {
                continue;
            }
            $historial[] = array_merge($dia, $i === 0 ? ['fecha' => $f->toDateString()] : [
                'fecha' => $f->toDateString(),
                'hallazgos' => 2 + $i % 4,
                'ftq' => 0.978 + ($i % 6) / 500,
                'scrap' => 2200 + ($i % 5) * 300,
            ]);
        }

        return response()->json([
            'areas' => ['Almacén', 'Corte', 'Ensamble', 'Loom', 'Calidad'],
            'fecha' => $fecha,
            'metas' => $metas,
            'dia' => $dia,
            'historial' => array_reverse($historial),
        ]);
    }
}
