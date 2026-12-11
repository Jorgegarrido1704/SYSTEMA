<?php

namespace App\Http\Controllers;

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

        return view('oee.index', ['value' => $value, 'cat' => $cat]);
    }

    public function appJointtiemposCompletos(Request $request)
    {
        $fechaDelDia = $request->input('fecha') ?? Carbon::now()->format('Y-m-d');
        $maquina = $request->input('maquina') ?? '';
        $runnigGrantotal = 0;
        $stopGrantotal = 0;
        $totalCortes = 0;
        $query = DB::connection('toi')->table('lecturas');
        $query2 = DB::connection('toi')->table('cutting_machine_stops');
        $query3 = DB::connection('toi')->table('calidad_corte_oee');
        $totalMaquinas = 6; // Valor predeterminado si no se filtra por máquina
        if ($maquina != '') {
            $totalMaquinas = 1;
            $query->where('maquina', $maquina);
            $query2->where('maquina', $maquina);
            $query3->where('maquina', $maquina);
        }

        $coleccionGeneral = $query
            ->whereBetween('fecha', [$fechaDelDia.' 07:30:00', $fechaDelDia.' 19:30:00'])
            ->orderBy('maquina', 'ASC')
            ->orderBy('fecha', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->groupBy('maquina');
        $resultadoPorMaquina = [];
        // registro de paros de corte

        $registrosdeParospordia = $query2->selectRaw('sum(time_min) as paros')->where('fecha', $fechaDelDia)->get();
        $registrosparos = $registrosdeParospordia[0]->paros != null ? $registrosdeParospordia[0]->paros : 0;

        // registro fallas calidad
        $fallasCalidad = $query3->selectRaw('sum(qty_errores) as paros')->where('fecha', $fechaDelDia)->get();
        $totalFallasCalidad = $fallasCalidad[0]->paros != null ? $fallasCalidad[0]->paros : 0;

        foreach ($coleccionGeneral as $nombreMaquina => $lecturas) {

            $horasBase = ['07:30:00', '08:30:00', '09:30:00', '10:30:00', '11:30:00', '12:30:00', '13:30:00',
                '14:30:00', '15:30:00', '16:30:00', '17:30:00', '18:30:00'];
            $run = array_fill_keys($horasBase, 0);
            $stop = array_fill_keys($horasBase, 0);

            $parosTotales = 0;
            $runningTotal = 0;

            $lastTiempo = null;
            $lasStatus = null;

            foreach ($lecturas as $row) {
                $estatus = $row->estado;
                $fechaActual = strtotime($row->fecha);
                $horaFormateada = Carbon::parse($row->fecha)->format('H');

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

                    // Determinar el bloque sutilmente usando rangos de tiempo
                    foreach ($horasBase as $horaInicio) {
                        $limiteInicio = Carbon::parse($horaInicio)->subSecond()->format('H:i:s'); // ej. 07:29:59
                        $limiteFin = Carbon::parse($horaInicio)->addHour()->format('H:i:s');     // ej. 08:30:00

                        // Ajuste para el último bloque
                        if ($horaInicio === '14:30:00') {
                            $limiteFin = '15:30:01';
                        }

                        if ($horaFormateada > $limiteInicio && $horaFormateada <= $limiteFin) {
                            $run[$horaInicio] += $diffTimeMinutes;
                            break;
                        }
                    }
                }

                // Calcular el complemento para STOP por cada hora recorriendo el bloque
                foreach ($horasBase as $horaInicio) {
                    $stop[$horaInicio] = max(0, 60 - $run[$horaInicio]);
                }

                $lastTiempo = $fechaActual;
                $lasStatus = $estatus;
            }

            // Guardamos los datos procesados de esta máquina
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
        $cortes = $query
            ->where('estado', 'Corte')
            ->whereBetween('fecha', [$fechaDelDia.' 07:30:00', $fechaDelDia.' 19:30:00'])
            ->orderBy('fecha', 'ASC')
            ->orderBy('id', 'ASC')
            ->count();
        $cortesEnElPlan = 0;
        // Cortes totales planeados
        $planes = ScheduleDaily::dataPerDate($fechaDelDia)
            ->with('line')
            ->withCount('cortes')   // crea $plan->cortes_count
            ->get();

        $cortesEnElPlan = $planes->sum(fn ($p) => $p->cortes_count * $p->plan_qty);

        $resultadoPorMaquina['registrosparos'] = ['tiempo_total_detenido' => round($registrosparos, 2)];

        $totalCortes = $totalCortes > 0 ? $totalCortes : 1; //
        // Productivity this is with times
        // $productividad = round($tiempoDisponible / ((450 * $totalMaquinas) - $registrosparos) * 100, 2);
        // Productivity
        $productividad = round(($totalCortes / $cortesEnElPlan) * 100, 2);

        // Quality
        $porcentajeCalidad = round((($totalCortes - $totalFallasCalidad) / $totalCortes) * 100, 2);
        // Disponibility
        $disponibilidad = round((((450 * $totalMaquinas) - $registrosparos) / (450 * $totalMaquinas)) * 100, 2);
        // OEE Calculation
        $oee = (($porcentajeCalidad / 100) * ($disponibilidad / 100) * ($productividad / 100));
        $oee = round($oee * 100, 2);

        $datos = [
            'resultadoPorMaquina' => $resultadoPorMaquina,
            'disponibilidad' => $disponibilidad,
            'productividad' => $productividad,
            'oee' => $oee,
            'porcentajeCalidad' => $porcentajeCalidad,
            'totalCortes' => $totalCortes,
            'totalFallasCalidad' => $totalFallasCalidad,
        ];

        return response()->json($datos);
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

        // Top 3 defectos del día (ajusta 'tipo_defecto' al nombre real de tu columna)
        $topDefectos = DB::connection('toi')
            ->table('calidad_corte_oee')
            ->select('motivo', DB::raw('SUM(qty_errores) as total'))
            ->where('fecha', $fechaDelDia)
            ->groupBy('motivo')
            ->orderByDesc('total')
            ->limit(3)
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
                ->limit(3)
                ->get();

            return response()->json($paros);

        } catch (\Exception $e) {
            // Si algo falla, te devolverá un JSON con el error real en vez de romper la app
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
