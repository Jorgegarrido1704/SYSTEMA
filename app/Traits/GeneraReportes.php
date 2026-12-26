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
        $year = Carbon::now()->year;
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
            ->orderBy("{$tabla}.employeeNumber")
            ->orderBy("{$tabla}.fechaRegistro")
            ->get();

        $totales = [];
        $i = 2;

        foreach ($datos as $d) {
            $tiempoPlanta = $d->entrada
                ? round($this->minutos($d->entrada, $d->salida ?? Carbon::now()) / 60, 2)
                : 0;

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
        $year = Carbon::now()->year;
        $datestart = Carbon::now()->setISODate($year, $week, 1)->format('Y-m-d');
        $datefin = Carbon::now()->setISODate($year, $week, 7)->format('Y-m-d');

        $spreadsheet = IOFactory::load(storage_path('app/asistencia.xlsx'));
        $sheet = $spreadsheet->getActiveSheet();
        $titulo = str_replace(['*', ':', '/', '\\', '?', '[', ']'], '', $lider->employeeName);
        $sheet->setTitle(mb_substr($titulo, 0, 31));

        $sheet->setCellValue('P1', Carbon::now()->format('d-m-Y'));
        $sheet->setCellValue('C6', $lider->employeeArea ?? 'Sin área');
        $sheet->setCellValue('J6', $lider->employeeName);
        $sheet->setCellValue('D8', $week);
        $sheet->setCellValue('G8', $datestart);
        $sheet->setCellValue('M8', $datefin);

        foreach (['C', 'D', 'E', 'F', 'G', 'H', 'I'] as $n => $col) {
            $sheet->setCellValue($col.'11', Carbon::now()->setISODate($year, $week, $n + 1)->format('d-m'));
        }

        $asistencias = DB::table('assistence')
            ->where('week', $week)
            ->where('lider', $lider->employeeName)
            ->get();

        // columna => [campo del dia, campo horas extra, campo tt]
        $columnas = [
            'C' => ['lunes', 'extLunes', 'tt_lunes'],
            'D' => ['martes', 'extMartes', 'tt_martes'],
            'E' => ['miercoles', 'extMiercoles', 'tt_miercoles'],
            'F' => ['jueves', 'extJueves', 'tt_jueves'],
            'G' => ['viernes', 'extViernes', 'tt_viernes'],
            'H' => ['sabado', 'extSabado', 'tt_sabado'],
            'I' => ['domingo', 'extDomingo', 'tt_domingo'],
        ];

        $t = 12;
        foreach ($asistencias as $row) {
            $sheet->setCellValue('A'.$t, $row->name);
            $sheet->setCellValue('B'.$t, substr($row->id_empleado, 1));

            $codigos = [];
            foreach ($columnas as $col => [$dia, $extra, $tt]) {
                $codigo = strtoupper(str_replace('-', '', $row->$dia ?? ''));
                $codigos[] = $codigo;
                $sheet->setCellValue($col.$t, $codigo.' TE:'.$row->$extra.' TT:'.$row->$tt);
            }

            $sheet->setCellValue('J'.$t, $row->extras);
            $sheet->setCellValue('K'.$t, $row->tiempoPorTiempo);

            if (in_array('R', $codigos)) {
                $sheet->setCellValue('L'.$t, 'NO');
                $sheet->setCellValue('N'.$t, 'NOK');
                $sheet->setCellValue('P'.$t, 'NOK');
            } elseif (in_array('F', $codigos)) {
                $sheet->setCellValue('L'.$t, 'SI');
                $sheet->setCellValue('N'.$t, 'NOK');
                $sheet->setCellValue('P'.$t, 'NOK');
            } else {
                $sheet->setCellValue('L'.$t, 'NO');
                $sheet->setCellValue('M'.$t, 'OK');
                $sheet->setCellValue('O'.$t, 'OK');
            }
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
            $sheet->mergeCells("C{$t}:K{$t}");
            $sheet->setCellValue('C'.$t, $instruccion);
            $sheet->mergeCells("L{$t}:P{$t}");
            if ($n === 0) {
                $sheet->setCellValue('L'.$t, 'OBSERVACIONES');
            }
            $t++;
        }

        $sheet->getStyle('A10:P'.($t - 1))->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        // Firmas
        $t++;
        $firmas = [
            ['A', 'B', 'Autorizacion LIDER', $lider->employeeName],
            ['D', 'F', 'Autorizacion SUPERVISOR', $lider->employeeLider],
            ['H', 'J', 'Autorizacion GERENTE DE AREA', 'GUILLEN MIRANDA JUAN JOSE'],
            ['L', 'O', 'Autorizacion RH', 'AGUILAR HERNANDEZ ANA PAOLA'],
        ];

        foreach ($firmas as [$desde, $hasta, $rol, $nombre]) {
            foreach (['____________________________________________', $rol, $nombre] as $n => $texto) {
                $fila = $t + $n;
                $sheet->mergeCells("{$desde}{$fila}:{$hasta}{$fila}");
                $sheet->setCellValue($desde.$fila, $texto);
            }
        }

        foreach (range('A', 'P') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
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
