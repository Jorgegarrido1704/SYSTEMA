<?php

// app/Console/Commands/EnviarReportesSupervisores.php

namespace App\Console\Commands;

use App\Models\personalBergsModel;
use App\Traits\GeneraReportes;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnviarReportesSupervisores extends Command
{
    use GeneraReportes;

    protected $signature = 'reportes:supervisores {semana?}';

    protected $description = 'Envia los reportes semanales a cada supervisor';

    public function handle(): int
    {
        date_default_timezone_set('America/Mexico_City');
        $week = (int) ($this->argument('semana') ?? Carbon::now()->isoWeek());

        $nombres = personalBergsModel::whereNotNull('employeeLider')
            ->whereNotIn('employeeName', ['Hector Canor', ''])
            ->distinct()
            ->pluck('employeeLider');

        foreach ($nombres as $nombre) {
            $supervisor = personalBergsModel::where('employeeName', $nombre)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->where('status', '!=', 'Baja')
                ->first();

            if (! $supervisor) {
                $this->warn("Sin email: {$nombre}");

                continue;
            }

            try {
                $numeros = personalBergsModel::where('employeeLider', $nombre)
                    ->pluck('employeeNumber')
                    ->all();

                $reloj = $this->excelComoTexto($this->construirRelogChecador($week, $numeros));
                $lista = $this->excelComoTexto($this->construirListaAsistencia($week, $supervisor));
                $cuerpo = '<p>Hola <strong>'.e($nombre).'</strong>,</p>'
                        ."<p>Adjuntamos los reportes de la semana <strong>{$week}</strong>:</p>"
                        .'<ul>'
                        .'<li>Reporte de incidencias (reloj checador)</li>'
                        .'<li>Lista de asistencia</li>'
                        .'</ul>'
                        .'<p>Quedando atentos a sus comentarios y mejoras'
                        .'<p>Saludos,<br>Recursos Humanos & TI</p>';

                Mail::html(
                    $cuerpo,
                    function ($message) use ($supervisor, $week, $reloj, $lista) {
                        $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                        // $message->to('jgarrido@mx.bergstrominc.com')
                        $message->from('incidencias_semanales_rh@mx.bergstrominc.com', 'Incidencias RH')
                            ->to($supervisor->email)
                            ->cc([
                                'paguilar@mx.bergstrominc.com',
                                'mabibarra@mx.bergstrominc.com',
                                'jlopez@mx.bergstrominc.com',
                            ])
                            ->bcc('jgarrido@mx.bergstrominc.com')
                            ->subject("Reportes semana {$week}")
                            ->attachData($reloj, "Reporte_incidencias_semana_{$week}.xlsx", ['mime' => $mime])
                            ->attachData($lista, "Reporte_asistencias_semana_{$week}.xlsx", ['mime' => $mime]);
                    }
                );

                $this->info("Enviado a {$supervisor->email}");
            } catch (\Throwable $e) {
                Log::error("Reporte de {$nombre}: {$e->getMessage()}");
                $this->error("Error con {$nombre}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
