<?php

namespace App\Http\Controllers;

use App\Mail\solicitudVacacionesMail;
use App\Models\cortes_maquina_corte;
use App\Models\personalBergsModel;
use App\Models\po;
use App\Models\registoLogin;
use App\Models\regPar;
use App\Models\routingModel;
use App\Models\Wo;
use carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AdminSupControlloer extends Controller
{
    //

    public function index_admin(Request $request)
    {
        if (session('categoria') != 'SupAdmin') {
            return redirect('/login');
        } else {
            $empleados = personalBergsModel::select('employeeNumber', 'employeeName')
                ->where('status', 'Activo')->where('DaysVacationsAvailble', '>', 0)
                ->orderBy('employeeName', 'desc')->get();

            return view('SupAdmin', ['value' => session('user'), 'cat' => session('categoria'), 'empleados' => $empleados]);
        }
    }

    public function exelCalidad(Request $request)
    {
        $di = $request->input('di');
        $df = $request->input('df');
        $datos = new caliController;
        $datos->excel_calidad($di, $df);
    }

    public function datosOrdenes(Request $request)
    {
        try {
            $buscarWo = $request->input('buscarWo');
            $datosWo = $datosPass = $pnReg = $regftq = $paretos = [];
            $tableContent = $tableReg = $tableftq = $pullTest = '';
            $i = $ok = $nog = 0;

            $buscar = DB::table('registroparcial')
                ->orWhere('pn', 'like', '%'.$buscarWo.'%')
                ->orWhere('wo', 'like', '%'.$buscarWo.'%')
                ->get();

            $i = 0; // Initialize $i if it's not initialized

            foreach ($buscar as $row) {
                // Correct form ID concatenation
                $tableContent .= '<tr><form method="GET" id="form'.$i.'" name="form[]">';
                $tableContent .= '<td>'.$row->pn.'</td>';
                $tableContent .= '<td>'.$row->wo.'</td>';
                $tableContent .= '<td><input type="number" min="0"  id="plan'.$i.'" name="plan[]" value="'.$row->planpar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0"  id="precut'.$i.'" name="precut[]" value="'.$row->precut.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0"  id="tobecut'.$i.'" name="tobecut[]" value="'.$row->tobecut.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0"  id="cortPar'.$i.'" name="cortPar[]" value="'.$row->cortPar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0"  id="preterm'.$i.'" name="preterm[]" value="'.$row->preterm.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="tobeterm'.$i.'" name="tobeterm[]" value="'.$row->tobeterm.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="libePar'.$i.'" name="libePar[]" value="'.$row->libePar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="preassembly'.$i.'" name="preassembly[]" value="'.$row->preassembly.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="tobeassembly'.$i.'" name="tobeassembly[]" value="'.$row->tobeassembly.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="ensaPar'.$i.'" name="ensaPar[]" value="'.$row->ensaPar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="preloom'.$i.'" name="preloom[]" value="'.$row->preloom.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="tobeloom'.$i.'" name="tobeloom[]" value="'.$row->tobeloom.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="loomPar'.$i.'" name="loomPar[]" value="'.$row->loomPar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="preCalidad'.$i.'" name="preCalidad[]" value="'.$row->preCalidad.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="testPar'.$i.'" name="testPar[]" value="'.$row->testPar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="preemba'.$i.'" name="preemba[]" value="'.$row->preemba.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="embPar'.$i.'" name="embPar[]" value="'.$row->embPar.'" required ></td>';
                $tableContent .= '<td><input type="number" min="0" id="eng'.$i.'" name="eng[]" value="'.$row->eng.'" required ></td>';
                $tableContent .= '<td><input type="hidden" id="wo'.$i.'" name="wo[]" value="'.$row->wo.'" >
                    <input type="button" name="enviar" value="Guardar" onclick="submitForm('.$i.')" > </form></td>';
                $tableContent .= '</tr>';
                $pnReg[$i] = $row->pn;
                $i++;
            }
            $pnReg = array_unique($pnReg);

            foreach ($pnReg as $pnR) {
                $buscarR = DB::table('retiradad')
                    ->where('np', '=', $pnR)
                    ->get();
                if (count($buscarR) > 0) {
                    foreach ($buscarR as $rowR) {
                        $tableReg .= '<tr>';
                        $tableReg .= '<td>'.$rowR->np.'</td>';
                        $tableReg .= '<td>'.$rowR->wo.'</td>';
                        $tableReg .= '<td>'.$rowR->qty.'</td>';
                        $tableReg .= '<td>'.$rowR->fechaout.'</td>';
                        $tableReg .= '</tr>';
                    }
                } else {
                    $tableReg .= '<tr>';
                    $tableReg .= '<td></td>';
                    $tableReg .= '<td>'.'0'.'</td>';
                    $tableReg .= '<td>'.'0'.'</td>';
                    $tableReg .= '<td>'.'0'.'</td>';
                    $tableReg .= '</tr>';
                }

                $registroftq = DB::table('regsitrocalidad')
                    ->where('pn', '=', $pnR)
                    ->get();
                if (count($registroftq) > 0) {
                    foreach ($registroftq as $rowftq) {
                        $codigo = $rowftq->codigo;
                        if ($codigo == 'TODO BIEN') {
                            $ok++;
                        } else {
                            $nog++;
                        }
                    }
                    if (in_array($codigo, array_keys($regftq))) {
                        $regftq[$codigo]++;
                    } else {
                        $regftq[$codigo] = 1;
                    }

                    foreach ($regftq as $key => $value) {
                        $tableftq .= '<tr>';
                        $tableftq .= '<td>'.$key.'</td>';
                        $tableftq .= '<td>'.$value.'</td>';
                        $tableftq .= '</tr>';
                    }

                    $paretos[0] = $ok;
                    $paretos[1] = $nog;
                    $paretos[2] = round($ok / ($ok + $nog) * 100, 2);

                    $buscarRegistroPull = DB::table('registro_pull')
                        ->where('Num_part', '=', $pnR)
                        ->orderBy('id', 'desc')
                        ->get();
                    if (count($buscarRegistroPull) > 0) {
                        foreach ($buscarRegistroPull as $rowPull) {

                            $pullTest .= '<tr>';
                            $pullTest .= '<td>'.$rowPull->fecha.'</td>';
                            $pullTest .= '<td>'.$rowPull->Num_part.'</td>';
                            $pullTest .= '<td>'.$rowPull->calibre.'</td>';
                            $pullTest .= '<td>'.$rowPull->presion.'</td>';
                            $pullTest .= '<td>'.$rowPull->forma.'</td>';
                            $pullTest .= '<td>'.$rowPull->cont.'</td>';
                            $pullTest .= '<td>'.$rowPull->quien.'</td>';
                            $pullTest .= '<td>'.$rowPull->val.'</td>';
                            $pullTest .= '<td>'.$rowPull->tipo.'</td>';
                        }
                    } else {
                        $pullTest = '';
                    }
                } else {
                    $paretos[0] = 0;
                    $paretos[1] = 0;
                    $paretos[2] = 0;
                    $tableftq .= '<tr>';
                    $tableftq .= '<td>'.'0'.'</td>';
                    $tableftq .= '<td>'.'0'.'</td>';
                    $tableftq .= '</tr>';
                    $regftq['no se encontro'] = 0;
                    $pullTest = '';
                }
            }

            return response()->json([
                'pullTest' => $pullTest,
                'paretos' => $paretos,
                'tableftq' => $tableftq,
                'tableContent' => $tableContent,
                'tableReg' => $tableReg,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function altaDatos(Request $request)
    {
        try {
            // Validate the incoming request data
            $wo = $request->input('wo');
            $precut = $request->input('precut');
            $tobecut = $request->input('tobecut');
            $corte = $request->input('corte');
            $preterm = $request->input('preterm');
            $tobeterm = $request->input('tobeterm');
            $liber = $request->input('liber');
            $preassembly = $request->input('preassembly');
            $tobeassembly = $request->input('tobeassembly');
            $ensa = $request->input('ensa');
            $preloom = $request->input('preloom');
            $tobeloom = $request->input('tobeloom');
            $loom = $request->input('loom');
            $pre = $request->input('pre');
            $cali = $request->input('cali');
            $preemba = $request->input('preemba');
            $emba = $request->input('emba');
            $eng = $request->input('eng');
            $plan = $request->input('plan');

            DB::table('registroparcial')->where('wo', $wo)->update([
                'planpar' => $plan,
                'precut' => $precut,
                'tobecut' => $tobecut,
                'cortPar' => $corte,
                'preterm' => $preterm,
                'tobeterm' => $tobeterm,
                'libePar' => $liber,
                'preassembly' => $preassembly,
                'tobeassembly' => $tobeassembly,
                'ensaPar' => $ensa,
                'preloom' => $preloom,
                'tobeloom' => $tobeloom,
                'loomPar' => $loom,
                'preCalidad' => $pre,
                'testPar' => $cali,
                'preemba' => $preemba,
                'embPar' => $emba,
                'eng' => $eng,
            ]);

            return response()->json(['success' => 'Data received and saved successfully']);
        } catch (\Exception $e) {
            // Handle any exceptions and return the error message
            return response()->json(['error' => 'An error occurred while saving data: '.$e->getMessage()]);
        }
    }

    public function vsm_schedule()
    {
        $steps = [
            ['name' => 'Customer Order', 'label' => 'Trigger', 'order' => 1],
            ['name' => 'Planning', 'label' => '1 day', 'order' => 2],
            ['name' => 'Cutting', 'label' => '1 day', 'order' => 3],
            ['name' => 'Terminals', 'label' => '1 day', 'order' => 4],
            ['name' => 'Sub-Assembly', 'label' => '1 day', 'order' => 5],
            ['name' => 'Assembly', 'label' => '1 day', 'order' => 6],
            ['name' => 'Looming', 'label' => '1 day', 'order' => 7],
            ['name' => 'Testing', 'label' => '1 day', 'order' => 8],
            ['name' => 'Packing', 'label' => '1 day', 'order' => 9],
            ['name' => 'Shipping', 'label' => '1 day', 'order' => 10],
        ];

        return view('scheduleWork.ValueStreapMap', ['steps' => $steps, 'value' => session('user'), 'cat' => session('categoria')]);
    }

    public function index_schedule()
    {
        $value = session('user');
        $cat = session('categoria');
        if ($cat != 'SupAdmin') {
            return redirect('/login');
        }

        return view('scheduleWork.schedule_map', ['value' => $value, 'cat' => $cat]);
    }

    public function vsmData(Request $request)
    {

        $pnFiltro = trim((string) $request->query('pn', ''));

        // Une cada orden activa con su ruteo de tiempos por área.
        // Si una orden (pn) no tiene ruteo cargado en tiemposderuteo, no aparecerá
        // en este join (usa leftJoin + reporte aparte si necesitas detectar esos casos).
        $query = DB::table('registroparcial as r')
            ->join('tiemposderuteo as t', 'r.pn', '=', 't.pn')
            ->select(
                'r.id as registro_id',
                'r.pn',
                'r.wo',
                'r.orgQty',
                't.work',
                't.processtime',
                't.setupTime',
                DB::raw('(r.orgQty * t.processtime) as tiempo_proceso_min'),
                DB::raw('(r.orgQty * t.processtime + t.setupTime) as tiempo_total_min')
            );

        if ($pnFiltro !== '') {
            $query->where('r.pn', 'like', "%{$pnFiltro}%");
        }

        $detalle = $query->get();

        // ── Desglose por ÁREA (work) ──
        $porArea = $detalle->groupBy('work')->map(function ($rows, $work) {
            return [
                'area' => $work,
                'ordenes' => $rows->count(),
                'piezas_totales' => (float) $rows->sum('orgQty'),
                'tiempo_proceso_min' => round((float) $rows->sum('tiempo_proceso_min'), 2),
                'tiempo_setup_min' => round((float) $rows->sum('setupTime'), 2),
                'tiempo_total_min' => round((float) $rows->sum('tiempo_total_min'), 2),
            ];
        })->values();

        // ── Desglose por ARNÉS (pn) ──
        $porArnes = $detalle->groupBy('pn')->map(function ($rows, $pn) {
            // orgQty se repite una vez por cada área (misma orden, 6 filas).
            // Para no duplicarlo, tomamos un solo orgQty por registro_id (por orden) y sumamos.
            $orgQtyTotal = $rows->groupBy('registro_id')
                ->map(fn ($g) => $g->first()->orgQty)
                ->sum();

            return [
                'pn' => $pn,
                'ordenes' => $rows->pluck('wo')->unique()->values(),
                'orgQty_total' => (float) $orgQtyTotal,
                'tiempo_proceso_min' => round((float) $rows->sum('tiempo_proceso_min'), 2),
                'tiempo_setup_min' => round((float) $rows->sum('setupTime'), 2),
                'tiempo_total_min' => round((float) $rows->sum('tiempo_total_min'), 2),
                'areas' => $rows->map(fn ($r) => [
                    'area' => $r->work,
                    'tiempo_total_min' => round($r->tiempo_total_min, 2),
                ])->values(),
            ];
        })->values();

        // ── Totales generales ──
        $totalGeneral = [
            'ordenes_totales' => $detalle->pluck('registro_id')->unique()->count(),
            'arneses_distintos' => $detalle->pluck('pn')->unique()->count(),
            'tiempo_proceso_min' => round((float) $detalle->sum('tiempo_proceso_min'), 2),
            'tiempo_setup_min' => round((float) $detalle->sum('setupTime'), 2),
            'tiempo_total_min' => round((float) $detalle->sum('tiempo_total_min'), 2),
        ];
        $totalGeneral['tiempo_total_horas'] = round($totalGeneral['tiempo_total_min'] / 60, 2);

        // Órdenes activas cuyo pn NO tiene ruteo cargado (para detectar huecos de catálogo)
        $pnSinRuteo = DB::table('registroparcial as r')
            ->leftJoin('tiemposderuteo as t', 'r.pn', '=', 't.pn')
            ->whereNull('t.pn')
            ->when($pnFiltro !== '', fn ($q) => $q->where('r.pn', 'like', "%{$pnFiltro}%"))
            ->distinct()
            ->pluck('r.pn');

        return response()->json([
            'filtro' => $pnFiltro,
            'total_general' => $totalGeneral,
            'por_area' => $porArea,
            'por_arnes' => $porArnes,
            'pn_sin_ruteo' => $pnSinRuteo,
        ]);
    }

    public function timeLine(Request $request)
    {
        /*if (session('categoria') != 'SupAdmin') {
            return redirect('/login');
        }*/
        $np = $request->input('np');

        if ($np) {
            $registros = routingModel::Search($np);
        } else {
            $registros = routingModel::Search('1001489409');
        }

        return view('scheduleWork.timeLine', ['registros' => $registros, 'value' => session('user'), 'cat' => session('categoria')]);
    }

    public function registrosGenerales(Request $request)
    {
        if (session('categoria') != 'SupAdmin') {
            return redirect('/login');
        } else {
            if ($request->input('setAddWeek') == 1) {
                \App\Jobs\AddWeek::dispatch();
            } elseif ($request->input('setAddWeek') == 2) {
                \App\Jobs\reporteGeneral::dispatch();
            } elseif ($request->input('setAddWeek') == 3) {
                \App\Jobs\VacacionesRegistrosJob::dispatch();
            } elseif ($request->input('setAddWeek') == 4) {
                \App\Jobs\respolados::dispatch();
            } elseif ($request->input('setAddWeek') == 5) {
                \App\Jobs\accionesCorrectivasJob::dispatch();
            } elseif ($request->input('setAddWeek') == 6) {
                \App\Jobs\reportemaquinasdecorte::dispatch();
            } elseif ($request->input('setAddWeek') == 7) {
                \App\Jobs\updateRoutingsTimes::dispatch();
            } elseif ($request->input('setAddWeek') == 8) {
                set_time_limit(300);

                \Illuminate\Support\Facades\Artisan::call('reportes:supervisores', [
                    'semana' => now()->isoWeek(),
                ]);

                return back()->with('resultado', \Illuminate\Support\Facades\Artisan::output());
            }
        }

        return redirect('/SupAdmin');
    }

    public function removeVacations(Request $request)
    {
        $input = $request->all();
        $request->validate([
            'removePersonal' => 'required',
            'remover' => 'required|date',
        ]);
        $value = session('user');
        $dias_solicitados = 1;
        $pesonal = $input['removePersonal']; // employee Number
        $remover = $input['remover']; // fecha a remover

        $buscarFolio = DB::table('registro_vacaciones')
            ->where('id_empleado', '=', $pesonal)->where('fecha_de_solicitud', '=', $remover)
            ->orderBy('id', 'desc')->first();

        $buscarPersonal = DB::table('personalberg')
            ->where('employeeNumber', '=', $pesonal)
            ->first();

        $nombre = $buscarPersonal->employeeName;
        $area = $buscarPersonal->employeeArea;
        $supervisor = $buscarPersonal->employeeLider;
        if ($buscarFolio->usedYear == Carbon::now()->year) {
            DB::table('personalberg')
                ->where('employeeNumber', '=', $pesonal)
                ->update(['currentYear' => DB::raw('currentYear + '.$dias_solicitados), 'DaysVacationsAvailble' => DB::raw('DaysVacationsAvailble + '.$buscarFolio->dias_solicitados)]);
        } elseif ($buscarFolio->usedYear == Carbon::now()->subYear()->year) {
            DB::table('personalberg')
                ->where('employeeNumber', '=', $pesonal)
                ->update(['lastYear' => DB::raw('lastYear + '.$dias_solicitados), 'DaysVacationsAvailble' => DB::raw('DaysVacationsAvailble + '.$buscarFolio->dias_solicitados)]);
        } elseif ($buscarFolio->usedYear == Carbon::now()->addYear()->year) {
            DB::table('personalberg')
                ->where('employeeNumber', '=', $pesonal)
                ->update(['nextYear' => DB::raw('nextYear + '.$dias_solicitados), 'DaysVacationsAvailble' => DB::raw('DaysVacationsAvailble + '.$buscarFolio->dias_solicitados)]);
        }

        // $link = URL::temporarySignedRoute('loginWithoutSession', now()->addMinutes(30), ['user' => 'Juan G']);
        $contend = [
            'asunto' => 'Eliminacion de Vacaciones',
            'nombre' => $nombre,
            'departamento' => $area,
            'supervisor' => $supervisor,
            'fecha_de_solicitud' => $remover,
            'fecha_retorno' => '',
            'dias_solicitados' => $dias_solicitados ?? 1,
            'Folio' => 'VAC-'.$buscarFolio->id,
        ];
        registoLogin::create(['fecha' => carbon::now()->format('d-m-Y H:i'), 'userName' => session('user'), 'action' => 'Eliminacion de Vacaciones para el empleado ID: '.$pesonal.' - Folio: VAC-'.$buscarFolio->id]);
        DB::table('registro_vacaciones')->where('id', $buscarFolio->id)->delete();

        $email = ['paguilar@mx.bergstrominc.com', 'mabibarra@mx.bergstrominc.com', 'jlopez@mx.bergstrominc.com'];

        Mail::to($email)->cc('jgarrido@mx.bergstrominc.com')->send(new solicitudVacacionesMail($contend, 'Eliminacion de Vacaciones'));

        return redirect()->route('SupAdmin')->with('success', 'Vacaciones Removidas correctamente.');
    }

    public function datosVsm(Request $request)
    {
        return response()->json([
            'corte' => Proceso::where('nombre', 'corte')->first(),
            'shrink' => Proceso::where('nombre', 'shrink')->first(),
            'global' => ['demanda_diaria' => Pedido::hoy()->count()],
        ]);
    }

    public function reactivacion_wo(Request $request)
    {
        $input = $request->all();
        $request->validate([
            'work_order_reactive' => 'required',
        ]);
        $work_order_reactive = $input['work_order_reactive'];
        //  dd($work_order_reactive);
        $datos_work = DB::table('retiradad')->where('wo', $work_order_reactive)->first();

        //  dd($datos_work->sono);
        DB::table('po')->where('po', '=', $datos_work->sono)->delete();
        DB::table('corte')->where('wo', '=', $datos_work->wo)->delete();
        DB::table('carga_congelada')->where('wo', '=', $datos_work->wo)->delete();

        $rev = explode('R', $datos_work->codigo)[1];

        DB::table('registro')->Insert([
            'wo' => $datos_work->wo,
            'cliente' => $datos_work->cliente,
            'NumPart' => $datos_work->np,
            'rev' => $rev ?? '-',
            'po' => $datos_work->sono,
            'Qty' => $datos_work->qty,
            'orday' => $datos_work->fechaing,
            'reqday' => $datos_work->fechaout,
            'info' => $datos_work->codigo,
            'description' => 'Orden Reactivada',
            'price' => 0.01,
        ]);
        DB::table('retiradad')->where('wo', $work_order_reactive)->delete();

        return redirect()->back()->with('success', 'WO reactivado correctamente.');

    }

    public function finalizar_wo(Request $request)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($cat == '' || $value == '') {
            return redirect('/login');
        }
        $wo = $request->input('finish_work_order');
        $work = Wo::where('wo', $wo)->update(['count' => '20']);

        return redirect()->back()->with('success', 'WO finalizada correctamente.');

    }

    public function change_order_qty(Request $request)
    {
        $value = session('user');
        $cat = session('categoria');
        if ($cat == '' || $value == '') {
            return redirect('/login');
        }
        $wo = $request->input('change_qty');
        $qty = $request->input('qty_in_order');
        $work = Wo::select('po')->where('wo', $wo)->where('count', '=', '1')->first();
        if (empty($work)) {
            return redirect()->back()->with('error', 'Orden no esta en planeacion.');
        }
        $po = $work->po;
        Wo::where('wo', $wo)->update(['Qty' => $qty]);
        Po::where('po', $po)->update(['qty' => $qty]);
        regPar::where('wo', $wo)->update(['orgQty' => $qty, 'planpar' => $qty]);

        return redirect()->back()->with('success', 'WO finalizada correctamente.');

    }

    public function Add_cort_perDay(Request $request)
    {
        $registro_corte = new cortes_maquina_corte;
        $registro_corte->M1 = $request->input('m1');
        $registro_corte->M2 = $request->input('m2');
        $registro_corte->M3 = $request->input('m3');
        $registro_corte->M4 = $request->input('m4');
        $registro_corte->M5 = $request->input('m5');
        $registro_corte->M6 = $request->input('m6');
        $registro_corte->M7 = $request->input('m7');
        $registro_corte->fecha_de_trabajo = $request->input('fecha_de_trabajo');
        $registro_corte->turno = $request->input('shift');
        $registro_corte->save();

        return redirect()->back()->with('success', 'Se han agregado correctamente');
    }

    public function cancel_order(Request $request)
    {
        if (empty(session('user'))) {
            return redirect('/');
        }

        try {
            $wo = $request->input('cancel_order');
            DB::transaction(function () use ($wo) {
                // lockForUpdate evita que otro proceso modifique el registro mientras se elimina
                $orden = Wo::where('wo', $wo)->lockForUpdate()->first();

                if (! $orden) {
                    throw new \RuntimeException("La WO {$wo} no existe.");
                }

                // Primero los registros hijos y al final el padre
                Po::where('po', $orden->po)->delete();
                regPar::where('wo', $wo)->delete();
                Wo::where('wo', $wo)->delete();

            });

            return redirect()->back()->with('success', 'Se eliminó la WO');

        } catch (Throwable $e) {
            Log::error('Error al cancelar WO', [
                'wo' => $wo,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'No se pudo eliminar la WO. Intenta de nuevo.');
        }
    }
}
