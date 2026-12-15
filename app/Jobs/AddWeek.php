<?php

namespace App\Jobs;

use App\Models\assistence;
use App\Models\personalBergsModel;
use App\Models\registroVacacionesModel;
use App\Models\relogChecadorModel;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AddWeek implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        $week = intval(date('W'));
        $year = $week <= 1 ? Carbon::now()->year + 1 : Carbon::now()->year;
        $today = Carbon::now()->dayOfWeekIso;
        $days = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes', 'sabado', 'domingo'];
        $day = $days[$today - 1];
        $dates = Carbon::now()->format('Y-m-d');
        $hollyDays = [
            '2026-01-01',
            '2026-01-02',
            '2026-02-02',
            '2026-03-16',
            '2026-04-03',
            '2026-05-01',
            '2026-09-16',
            '2026-11-16',
            '2026-12-25', ];
        if (in_array($dates, $hollyDays)) {
            assistence::where('week', '=', $week)
                ->where('yearOfAssistence', '=', $year)
                ->whereIn($day, ['-', '', null, ' '])
                ->update([$day => 'PCS']);
        } else {
            if (carbon::now()->hour >= 6 && carbon::now()->hour <= 10) {
                $registrosEmpleados = personalBergsModel::where('employeeShift', '=', 'firstShift')->where('status', '!=', 'Baja')->where('typeWorker', '!=', 'Corporativo')
                    ->orderBy('employeeArea', 'ASC')->get();

                foreach ($registrosEmpleados as $registroEmpleado) {
                    $registro = '';
                    if (assistence::where('week', '=', $week)->where('id_empleado', '=', $registroEmpleado->employeeNumber)
                        ->where('yearOfAssistence', '=', $year)->count() == 0) {
                        assistence::insert([
                            'id_empleado' => $registroEmpleado->employeeNumber,
                            'week' => $week,
                            'lider' => $registroEmpleado->employeeLider,
                            'name' => $registroEmpleado->employeeName,
                            'yearOfAssistence' => $year,
                            'shift' => $registroEmpleado->employeeShift,
                        ]);
                    }
                    if (registroVacacionesModel::where('id_empleado', '=', $registroEmpleado->employeeNumber)->where('fecha_de_solicitud', '=', $dates)->exists()) {
                        $registro = 'V';
                    } elseif (relogChecadorModel::where('employeeNumber', '=', $registroEmpleado->employeeNumber)
                        ->where('fechaRegistro', '=', $dates)->exists()) {
                        $registro = 'OK';

                    } elseif ($today == 6 || $today == 7) {
                        $registro = 'N/A';
                    } elseif ($registroEmpleado->employeeNumber == 'i2047' or $registroEmpleado->employeeNumber == 'i2116'
                    or $registroEmpleado->employeeNumber == 'i2117' or $registroEmpleado->employeeNumber == 'i2214'
                    or $registroEmpleado->employeeNumber == 'i2052' or $registroEmpleado->employeeNumber == 'i2215'
                    or $registroEmpleado->employeeNumber == 'i2071' or $registroEmpleado->employeeNumber == 'i2415') {
                        $registro = 'HE';
                    } elseif ($registroEmpleado->typeWorker == 'Practicante') {
                        $registro = 'PCT';
                    } elseif ($registroEmpleado->typeWorker == 'Asimilado') {
                        $registro = 'ASM';
                    } elseif ($registroEmpleado->typeWorker == 'Servicio comprado') {
                        $registro = 'SCE';
                    } elseif ($registroEmpleado->status == 'Incapacidad') {
                        $registro = 'INC';
                    } else {
                        $registro = 'F';
                    }

                    assistence::where('week', '=', $week)
                        ->where('id_empleado', '=', $registroEmpleado->employeeNumber)
                        ->where('yearOfAssistence', '=', $year)
                        ->whereIn($day, ['-', '', null, ' ', 'F'])
                        ->update([$day => $registro]);

                }
            } elseif (carbon::now()->hour >= 18 && carbon::now()->hour <= 20) {
                $registrosEmpleados = personalBergsModel::where('employeeShift', '=', 'secondShift')->where('status', '!=', 'Baja')->where('typeWorker', '!=', 'Corporativo')
                    ->orderBy('employeeArea', 'ASC')->get();

                foreach ($registrosEmpleados as $registroEmpleado) {
                    $registro = '';
                    if (assistence::where('week', '=', $week)->where('id_empleado', '=', $registroEmpleado->employeeNumber)
                        ->where('yearOfAssistence', '=', $year)->count() == 0) {
                        assistence::insert([
                            'id_empleado' => $registroEmpleado->employeeNumber,
                            'week' => $week,
                            'lider' => $registroEmpleado->employeeLider,
                            'name' => $registroEmpleado->employeeName,
                            'yearOfAssistence' => $year,
                            'shift' => $registroEmpleado->employeeShift,
                        ]);
                    }
                    if (registroVacacionesModel::where('id_empleado', '=', $registroEmpleado->employeeNumber)->where('fecha_de_solicitud', '=', $dates)->exists()) {
                        $registro = 'V';
                    } elseif (relogChecadorModel::where('employeeNumber', '=', $registroEmpleado->employeeNumber)
                        ->where('fechaRegistro', '=', $dates)->exists()) {
                        $registro = 'N';
                    } elseif ($today == 6 || $today == 7) {
                        $registro = 'N/A';
                    } elseif ($registroEmpleado->typeWorker == 'Practicante') {
                        $registro = 'PCT';
                    } elseif ($registroEmpleado->typeWorker == 'Asimilado') {
                        $registro = 'ASM';
                    } elseif ($registroEmpleado->typeWorker == 'Servicio comprado') {
                        $registro = 'SCE';
                    } else {
                        $registro = 'F';
                    }

                    assistence::where('week', '=', $week)
                        ->where('id_empleado', '=', $registroEmpleado->employeeNumber)
                        ->where('yearOfAssistence', '=', $year)
                        ->whereIn($day, ['-', '', null, ' ', 'F'])
                        ->update([$day => $registro]);

                }
            }
        }
    }
}
