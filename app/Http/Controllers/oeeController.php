<?php

namespace App\Http\Controllers;

use App\Models\listasDeCorte;
use App\Models\schedule_ensamble\ScheduleDaily;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class oeeController extends Controller
{
    //
    public function indexEoo()
    {
        $value = session('user');
        $cat = session('categoria');
        if ($value == '' || $value == null) {
            return redirect('/');
        }
        /*
        $fechaDelDia = '2026-12-15';

        // Cortes planeados (dos consultas, cada una en su propia conexión)
        $planes = ScheduleDaily::dataPerDate($fechaDelDia)
            ->with('line:line_id,model_number')   // ajusta a las columnas reales
            ->get();

        $pns = $planes->pluck('line.model_number')->filter()->unique()->values();

        $cortesPorPn = listasDeCorte::whereIn('pn', $pns)
            ->selectRaw('pn, COUNT(*) as total')
            ->groupBy('pn')
            ->pluck('total', 'pn');

        $cortesEnElPlan = $planes->sum(
            fn ($p) => ($cortesPorPn[$p->line?->model_number] ?? 0) * $p->plan_qty
        );

        dd($fechaDelDia, $cortesEnElPlan, $planes, $pns, $cortesPorPn); */

        return view('oee.index', ['value' => $value, 'cat' => $cat]);
    }

    public function appJointtiemposCompletos(Request $request)
    {

        try {
            $fechaDelDia = $request->input('fecha') ?? Carbon::now()->format('Y-m-d');
            $siguienteDia = Carbon::parse($fechaDelDia)->addDay()->format('Y-m-d');
            $maquina = $request->input('maquina') ?? '';
            $inicio = $fechaDelDia.' 07:30:00';
            $fin = $siguienteDia.' 07:29:00';
            $inicioTs = strtotime($inicio);

            $runnigGrantotal = 0;
            $stopGrantotal = 0;
            $totalMaquinas = $maquina !== '' ? 1 : 6;

            $horasBase = ['07:30:00', '08:30:00', '09:30:00', '10:30:00', '11:30:00', '12:30:00',
                '13:30:00', '14:30:00', '15:30:00', '16:30:00', '17:30:00', '18:30:00'];

            // Builders base (se clonan para no arrastrar condiciones)
            $queryLecturas = DB::connection('toi')->table('lecturas')
                ->whereBetween('fecha', [$inicio, $fin]);
            $queryParos = DB::connection('toi')->table('cutting_machine_stops')
                ->whereBetween('fecha', [$inicio, $fin]);
            $queryCalidad = DB::connection('toi')->table('calidad_corte_oee')
                ->whereBetween('fecha', [$inicio, $fin]);

            if ($maquina !== '') {
                $queryLecturas->where('maquina', $maquina);
                $queryParos->where('maquina', $maquina);
                $queryCalidad->where('maquina', $maquina);
            }

            // Lecturas agrupadas por máquina
            $coleccionGeneral = (clone $queryLecturas)
                ->orderBy('maquina', 'ASC')
                ->orderBy('fecha', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->groupBy('maquina');

            // Paros de corte y fallas de calidad
            $registrosparos = (float) ((clone $queryParos)->sum('time_min') ?? 0);
            $totalFallasCalidad = (float) ((clone $queryCalidad)->sum('qty_errores') ?? 0);

            // Total de cortes reales
            $totalCortes = (clone $queryLecturas)->where('estado', 'Corte')->count();

            // Tiempos por máquina
            $resultadoPorMaquina = [];

            foreach ($coleccionGeneral as $nombreMaquina => $lecturas) {
                $run = array_fill_keys($horasBase, 0);
                $stop = array_fill_keys($horasBase, 0);

                $parosTotales = 0;
                $runningTotal = 0;
                $lastTiempo = null;
                $lasStatus = null;

                foreach ($lecturas as $row) {
                    $estatus = $row->estado;
                    $fechaActual = strtotime($row->fecha);

                    if ($lastTiempo === null) {
                        $lastTiempo = $fechaActual;
                        $lasStatus = $estatus;

                        continue;
                    }

                    $diffTimeSeconds = abs($fechaActual - $lastTiempo);
                    $diffTimeMinutes = round($diffTimeSeconds / 60, 2);

                    if ($lasStatus == 'STOP' && $diffTimeSeconds > 6) {
                        $parosTotales += $diffTimeMinutes;
                        $stopGrantotal += $diffTimeMinutes;
                    } else {
                        $runningTotal += $diffTimeMinutes;
                        $runnigGrantotal += $diffTimeMinutes;

                        // Bloque horario según minutos transcurridos desde las 07:30
                        $minutosDesdeInicio = (int) floor(($fechaActual - $inicioTs) / 60);
                        $indice = intdiv(max(0, $minutosDesdeInicio), 60);
                        $claveHora = $horasBase[$indice] ?? null;

                        if ($claveHora !== null) {
                            $run[$claveHora] += $diffTimeMinutes;
                        }
                    }

                    $lastTiempo = $fechaActual;
                    $lasStatus = $estatus;
                }

                // Complemento de STOP por hora (una sola vez por máquina)
                foreach ($horasBase as $h) {
                    $stop[$h] = max(0, 60 - $run[$h]);
                }

                $resultadoPorMaquina[$nombreMaquina] = [
                    'tiempo_funcionando_total' => round($runningTotal, 2),
                    'tiempo_detenido_total' => round($parosTotales, 2),
                    'desglose_por_hora' => [
                        'funcionando' => $run,
                        'detenido' => $stop,
                    ],
                ];
            }

            $resultadoPorMaquina['total'] = [
                'tiempo_total_funcionando' => round($runnigGrantotal, 2),
            ];
            $resultadoPorMaquina['registrosparos'] = [
                'tiempo_total_detenido' => round($registrosparos, 2),
            ];

            // Cortes planeados (dos consultas, cada una en su propia conexión)
            $planes = ScheduleDaily::dataPerDate($fechaDelDia)
                ->with('line:line_id,model_number')   // ajusta a las columnas reales
                ->get();

            $pns = $planes->pluck('line.model_number')->filter()->unique()->values();

            $cortesPorPn = listasDeCorte::whereIn('pn', $pns)
                ->selectRaw('pn, COUNT(*) as total')
                ->groupBy('pn')
                ->pluck('total', 'pn');

            $cortesEnElPlan = $planes->sum(
                fn ($p) => ($cortesPorPn[$p->line?->model_number] ?? 0) * $p->plan_qty
            );

            $cortesEnElPlan = $cortesEnElPlan > 0 ? $cortesEnElPlan : 0; // Evita división por cero
            $totalCortes = $totalCortes > 0 ? $totalCortes : 0; // Evita división por cero
            // Productividad
            if ($cortesEnElPlan > 0 && $totalCortes > 0) {
                $productividad = round(($totalCortes / $cortesEnElPlan) * 100, 2);
            } elseif ($cortesEnElPlan === 0 && $totalCortes > 0) {
                $productividad = 100; // Si no hay cortes planeados, pero sí reales, consideramos 100% productivo
            } else {
                $productividad = 0; // Si no hay cortes planeados ni reales, consideramos 0% productivo
            }

            // Calidad
            $porcentajeCalidad = $totalCortes > 0
                ? round((($totalCortes - $totalFallasCalidad) / $totalCortes) * 100, 2)
                : 0;

            // Disponibilidad
            //  $minutosPlaneados = 450 * $totalMaquinas; // con un shift
            $minutosPlaneados = (19 * 60) * $totalMaquinas; // con todo el tiempo de 07:30 a 07:29 del día siguiente
            $disponibilidad = round((($minutosPlaneados - $registrosparos) / $minutosPlaneados) * 100, 2);

            // OEE
            $oee = round(
                ($porcentajeCalidad / 100) * ($disponibilidad / 100) * ($productividad / 100) * 100,
                2
            );

            return response()->json([
                'oee' => $oee,
                'disponibilidad' => $disponibilidad,
                'productividad' => $productividad,
                'cortesPlaneados' => $cortesEnElPlan,
                'porcentajeCalidad' => $porcentajeCalidad,
                'totalCortes' => $totalCortes,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'archivo' => basename($e->getFile()),
                'linea' => $e->getLine(),
            ], 500);
        }
    }

    public function appJointtiemposCalidad(Request $request)
    {
        $fechaDelDia = $request->input('fecha') ?? Carbon::now()->format('Y-m-d');

        $coleccionGeneral = DB::connection('toi')
            ->table('calidad_corte_oee')
            ->where('fecha', $fechaDelDia)
            ->orderBy('maquina', 'ASC')
            ->orderBy('fecha', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->groupBy('maquina');

        // Top 5 defectos del día (ajusta 'tipo_defecto' al nombre real de tu columna)
        $topDefectos = DB::connection('toi')
            ->table('calidad_corte_oee')
            ->select('motivo', DB::raw('SUM(qty_errores) as total'))
            ->where('fecha', $fechaDelDia)
            ->groupBy('motivo')
            ->orderByDesc('total')
            ->limit(5)
            ->get();
        foreach ($topDefectos as $defecto) {
            $buscarDefectoNombre = DB::table('clavecali')->where('clave', $defecto->motivo)->first();
            $defecto->defecto = $buscarDefectoNombre ? $buscarDefectoNombre->defecto : 'Desconocido';
        }

        return response()->json([
            'detalle' => $coleccionGeneral,
            'topDefectos' => $topDefectos,
        ]);
    }

    // NUEVO: detalle de paros (para la tabla, ya que solo tenías el SUM)
    public function appJointtiemposParos(Request $request)
    {
        $fechaDelDia = $request->input('fecha') ?? Carbon::now()->format('Y-m-d');

        try {
            // Si no viene fecha, usamos la de hoy
            $fechaDelDia = $request->input('fecha') ?? Carbon::now()->format('Y-m-d');

            $paros = DB::connection('toi')
                ->table('cutting_machine_stops')
                ->select('maquina', 'motive', DB::raw('SUM(time_min) as tiempo_total'))
                ->where('fecha', $fechaDelDia)
                ->groupBy('maquina', 'motive')
                ->orderBy(DB::raw('SUM(time_min)'), 'DESC') // Más seguro para evitar fallos de SQL estricto
                ->limit(5)
                ->get();

            return response()->json($paros);

        } catch (\Exception $e) {
            // Si algo falla, te devolverá un JSON con el error real en vez de romper la app
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
