<?php

// app/Traits/GeneraReportes.php

namespace App\Traits;

use App\Models\personalBergsModel;   // ajusta si tus modelos estan en otro namespace
use App\Models\relogChecadorModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

trait GeneraReportes
{
    /**
     * $numeros = null genera el reporte de todos los empleados.
     */
    protected function construirRelogChecador(int $week, ?array $numeros = null): Spreadsheet
    {
        $year = Carbon::now()->isoWeekYear;
        $inicio = Carbon::now()->setISODate($year, $week, 1)->format('Y-m-d 00:00:00');
        $fin = Carbon::now()->setISODate($year, $week, 7)->format('Y-m-d 23:59:59');

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Reloj Checador Semanal');
        $sheet->fromArray([
            'Numero de empleado', 'Dias de la semana', 'Hora de entrada', 'Hora de salida',
            'Tiempo en planta (Horas)', 'Tiempo de desayuno (minutos)', 'Tiempo de comida (minutos)',
            'Tiempo de permiso (minutos)', 'Tiempo de retardo (minutos)', 'Horas extra (horas)',
            'Horas extra reales (horas)', 'Comentarios', 'Nombre', 'Turno', 'Horario',
        ], null, 'A1');

        $tabla = (new relogChecadorModel)->getTable();       // relogchecador
        $personal = (new personalBergsModel)->getTable();    // personalberg

        $datos = relogChecadorModel::query()
            ->leftJoin("{$personal} as p", 'p.employeeNumber', '=', "{$tabla}.employeeNumber")
            ->select(
                "{$tabla}.*",
                'p.employeeName',
                'p.typeWorker',
                'p.employeeShift',
                'p.employeeSchedule'
            )
            ->whereBetween("{$tabla}.fechaRegistro", [$inicio, $fin])
            ->when($numeros !== null, fn ($q) => $q->whereIn("{$tabla}.employeeNumber", $numeros))
            ->where(fn ($q) => $q->whereNull('p.status')->orWhere('p.status', '!=', 'Baja'))
            ->orderBy("{$tabla}.employeeNumber")
            ->orderBy("{$tabla}.fechaRegistro")
            ->get();

        $totales = [];
        $i = 2;

        foreach ($datos as $d) {
            $tiempoPlanta = round($this->minutosTrabajados($d->entrada, $d->salida) / 60, 2);

            $desayuno = $this->minutos($d->desayunoSalida, $d->desayunoEntrada);
            $comida = $this->minutos($d->comidaSalida, $d->comidaEntrada);
            $permisos = $this->minutos($d->permisoSalida, $d->permisoEntrada)
                + $this->minutos($d->permiso2Salida, $d->permiso2Entrada)
                + $this->minutos($d->permiso3Salida, $d->permiso3Entrada);

            if ($d->typeWorker === 'Directo') {
                $retardos = $d->entrada <= '07:30:59' ? 0 : $this->minutos('07:30:59', $d->entrada);
            } else {
                $retardos = $d->entrada <= '08:00:59' ? 0 : $this->minutos('08:00:00', $d->entrada);
            }

            $horasExtras = $tiempoPlanta > 10 ? round($tiempoPlanta - 10, 2) : 0;
            $horasExtrasReales = $tiempoPlanta > 10
                ? round($tiempoPlanta - (10 + round($permisos / 60, 2)), 2)
                : 0;

            $valores = compact(
                'tiempoPlanta', 'desayuno', 'comida', 'permisos',
                'retardos', 'horasExtras', 'horasExtrasReales'
            );
            foreach ($valores as $campo => $valor) {
                $totales[$d->employeeNumber][$campo] = ($totales[$d->employeeNumber][$campo] ?? 0) + $valor;
            }

            $sheet->fromArray([
                $d->employeeNumber, $d->fechaRegistro, $d->entrada, $d->salida,
                $tiempoPlanta, $desayuno, $comida, $permisos, $retardos,
                $horasExtras, $horasExtrasReales, $d->comentario,
                $d->employeeName, $d->employeeShift, $d->employeeSchedule,
            ], null, 'A'.$i, true);
            $i++;
        }

        foreach (range('A', 'O') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Hoja de totales
        $hoja = $spreadsheet->createSheet();
        $hoja->setTitle('Totales por semana');
        $hoja->fromArray([
            'Numero de empleado', 'Tiempo Total en planta (Horas)', 'Tiempo Total de desayuno (minutos)',
            'Tiempo Total de comida (minutos)', 'Tiempo Total de permiso (minutos)',
            'Tiempo Total de retardo (minutos)', 'Horas extra (horas)', 'Horas extra reales (horas)',
        ], null, 'A1');

        $row = 2;
        foreach ($totales as $numero => $valores) {
            $hoja->fromArray(array_merge([$numero], array_values($valores)), null, 'A'.$row, true);
            $row++;
        }

        foreach (range('A', 'H') as $col) {
            $hoja->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }

    protected function construirListaAsistencia(int $week, $lider): Spreadsheet
    {
        $year = Carbon::now()->isoWeekYear;
        $datestart = Carbon::now()->setISODate($year, $week, 1)->format('Y-m-d');
        $datefin = Carbon::now()->setISODate($year, $week, 7)->format('Y-m-d');

        $spreadsheet = IOFactory::load(storage_path('app/asistencia.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $titulo = str_replace(['*', ':', '/', '\\', '?', '[', ']'], '', $lider->employeeName);
        $sheet->setTitle(mb_substr($titulo, 0, 31));

        $sheet->setCellValue('U1', Carbon::now()->format('d-m-Y'));
        $sheet->setCellValue('C6', $lider->employeeArea ?? 'Sin área');
        $sheet->setCellValue('J6', $lider->employeeName);
        $sheet->setCellValue('D8', $week);
        $sheet->setCellValue('G8', $datestart);
        $sheet->setCellValue('M8', $datefin);

        // campo del dia => [columna Asistencia, columna TE, campo horas extra, titulo]
        $columnas = [
            'lunes' => ['C', 'D', 'extLunes', 'LUNES'],
            'martes' => ['E', 'F', 'extMartes', 'MARTES'],
            'miercoles' => ['G', 'H', 'extMiercoles', 'MIERCOLES'],
            'jueves' => ['I', 'J', 'extJueves', 'JUEVES'],
            'viernes' => ['K', 'L', 'extViernes', 'VIERNES'],
            'sabado' => ['M', 'N', 'extSabado', 'SABADO'],
            'domingo' => ['O', 'P', 'extDomingo', 'DOMINGO'],
        ];

        // La fecha va junto al nombre del dia (fila 10); la fila 11 es de la plantilla
        $n = 1;
        foreach ($columnas as [$colAsistencia, , , $titulo]) {
            $fecha = Carbon::now()->setISODate($year, $week, $n++)->format('d-m');
            $sheet->setCellValue($colAsistencia.'10', "{$titulo} {$fecha}");
        }

        $bajas = personalBergsModel::where('status', 'Baja')->pluck('employeeNumber')
            ->map(fn ($numero) => (string) $numero)
            ->all();

        $asistencias = DB::table('assistence')
            ->where('week', $week)
            ->where('lider', $lider->employeeName)
            ->where('yearOfAssistence', $year)
            ->get()
            ->reject(fn ($row) => in_array((string) $row->id_empleado, $bajas, true)
                || in_array(substr($row->id_empleado, 1), $bajas, true));

        $t = 12;
        foreach ($asistencias as $row) {
            $sheet->setCellValue('A'.$t, $row->name);
            $sheet->setCellValue('B'.$t, substr($row->id_empleado, 1));

            $incidencias = [];
            foreach ($columnas as $dia => [$colAsistencia, $colTe, $extra]) {
                $codigo = strtoupper(trim(str_replace('-', '', $row->$dia ?? '')));
                $sheet->setCellValue($colAsistencia.$t, $codigo);
                $sheet->setCellValue($colTe.$t, $row->$extra);

                if (in_array($codigo, ['V', 'R', 'PSS', 'PCS', 'F', 'INC'], true)) {
                    $incidencias[] = $codigo;
                }
            }

            [$horas, $descansos] = $this->resumenReloj($row->id_empleado, $datestart, $datefin);

            $sheet->setCellValue('Q'.$t, min($horas, 50));
            $sheet->setCellValue('R'.$t, round(max($horas - 50, 0), 2));
            $sheet->setCellValue('S'.$t, $descansos);
            $sheet->setCellValue('T'.$t, implode(', ', $incidencias));

            $pierdeBono = array_intersect($incidencias, ['R', 'F']) !== [];
            $sheet->setCellValue(($pierdeBono ? 'V' : 'U').$t, 'X');
            $t++;
        }

        // Tabla de conceptos
        $t++;
        $conceptos = [
            ['CONCEPTO', 'CODIGO', 'INSTRUCCIONES'],
            ['HORAS DOBLES', '# HORAS', 'DE 1 A 9 HORAS EXTRAS'],
            ['HORAS TRIPLES', '# HORAS', 'APARTIR DE LA DECIMA HORA EXTRA'],
            ['RETARDO', 'R', 'CONSIDERAR SOLO 5 MINUTOS DE TOLERANCIA'],
            ['FALTA INJUSTIFICADA', 'F', 'NO ASISTENCIA'],
            ['PERMISO SIN GOCE DE SUELDO', 'PSS', 'CUANDO COMRUEBAN MEDIANTE IMSS O SE DA UN PERMISO ESPECIAL PERO QUE SE COMPRUEBE CON DOCUMENTO OFICIAL'],
            ['PERMISO CON GOCE DE SUELDO', 'PCS', 'PERMISOS CON GOCE DE SUELDO COMO: MATRIMONIO/ FALLECIMIENTO/ PATERNIDAD/ INC INTERNA'],
            ['VACACION', 'V', 'CUANDO SE APLICA POR VACACION CON LA SOLICITUD PREVIA (SOLICITUD/OA)'],
            ['INCAPACIDAD', 'INC', 'INCAPACIDAD POR ENFERMEDAD GENERAL IMSS'],
        ];

        foreach ($conceptos as $n => [$concepto, $codigo, $instruccion]) {
            $sheet->setCellValue('A'.$t, $concepto);
            $sheet->setCellValue('B'.$t, $codigo);
            $sheet->mergeCells("C{$t}:P{$t}");
            $sheet->setCellValue('C'.$t, $instruccion);
            $sheet->mergeCells("Q{$t}:V{$t}");
            if ($n === 0) {
                $sheet->setCellValue('Q'.$t, 'OBSERVACIONES');
            }
            $t++;
        }

        $sheet->getStyle('A10:V'.($t - 1))->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        // Firmas
        $t++;
        $firmas = [
            ['A', 'B', 'Autorizacion LIDER', $lider->employeeName],
            ['D', 'H', 'Autorizacion SUPERVISOR', $lider->employeeLider],
            ['J', 'P', 'Autorizacion GERENTE DE AREA', 'GUILLEN MIRANDA JUAN JOSE'],
            ['R', 'V', 'Autorizacion RH', 'AGUILAR HERNANDEZ ANA PAOLA'],
        ];

        foreach ($firmas as [$desde, $hasta, $rol, $nombre]) {
            foreach (['____________________________________________', $rol, $nombre] as $n => $texto) {
                $fila = $t + $n;
                $sheet->mergeCells("{$desde}{$fila}:{$hasta}{$fila}");
                $sheet->setCellValue($desde.$fila, $texto);
            }
        }

        $sheet->getColumnDimension('T')->setWidth(28);

        return $spreadsheet;
    }

    /** Devuelve [horas en planta de lunes a domingo, descansos laborados] */
    protected function resumenReloj($idEmpleado, string $desde, string $hasta): array
    {
        $buscar = fn ($numero) => relogChecadorModel::where('employeeNumber', $numero)
            ->whereBetween('fechaRegistro', [$desde.' 00:00:00', $hasta.' 23:59:59'])
            ->get();

        $checadas = $buscar($idEmpleado);
        if ($checadas->isEmpty()) {
            $checadas = $buscar(substr($idEmpleado, 1));
        }

        $minutos = 0;
        $descansos = 0;
        $porDia = $checadas->groupBy(fn ($c) => Carbon::parse($c->fechaRegistro)->format('Y-m-d'));

        foreach ($porDia as $fecha => $registros) {
            if (! $registros->contains(fn ($c) => ! empty($c->entrada))) {
                continue;
            }

            if (Carbon::parse($fecha)->isWeekend()) {
                $descansos++;
            }

            // Si hay varios registros el mismo dia, se toma el mayor para no sumar doble
            $minutos += $registros->max(fn ($c) => $this->minutosTrabajados($c->entrada, $c->salida));
        }

        return [round($minutos / 60, 2), $descansos];
    }

    protected function minutosTrabajados($entrada, $salida): int
    {
        if (! $entrada || ! $salida) {
            return 0;
        }

        $inicio = Carbon::parse($entrada);
        $fin = Carbon::parse($salida);

        // Turno nocturno: la salida es al dia siguiente
        if ($fin->lt($inicio)) {
            $fin->addDay();
        }

        return (int) abs($inicio->diffInMinutes($fin));
    }

    protected function excelComoTexto(Spreadsheet $spreadsheet): string
    {
        ob_start();
        (new Xlsx($spreadsheet))->save('php://output');

        return ob_get_clean();
    }

    protected function minutos($inicio, $fin): int
    {
        if (! $inicio || ! $fin) {
            return 0;
        }

        return (int) abs(Carbon::parse($inicio)->diffInMinutes(Carbon::parse($fin)));
    }
}
