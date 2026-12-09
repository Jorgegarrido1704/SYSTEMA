<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Una fila por semana + turno + línea (equivale a una pestaña "Sch Wk xx-xx")
        Schema::create('schedule_header', function (Blueprint $t) {
            $t->increments('schedule_id');
            $t->date('week_start')->comment('Lunes de la semana');
            $t->string('shift', 10)->comment('1st / 2nd');
            $t->string('line', 50)->default('');
            $t->string('supervisor', 100)->nullable();
            $t->string('source_file', 255)->nullable();
            $t->string('source_sheet', 100)->nullable();
            $t->timestamp('loaded_at')->useCurrent();
            $t->unique(['week_start', 'shift', 'line'], 'uq_week_shift_line');
        });

        // Una fila por modelo dentro de un schedule
        Schema::create('schedule_line', function (Blueprint $t) {
            $t->increments('line_id');
            $t->unsignedInteger('schedule_id');
            $t->unsignedSmallInteger('row_no')->comment('fila original en Excel');
            $t->string('model_number', 50);
            $t->string('customer', 150)->nullable();
            $t->string('planning_family', 50)->nullable();
            $t->decimal('sales_price', 12, 2)->nullable();
            $t->decimal('adjusted_rate', 10, 2)->nullable()->comment('unidades / hora');
            $t->unique(['schedule_id', 'model_number', 'row_no'], 'uq_sched_model_row');
            $t->index('model_number', 'ix_model');
            $t->foreign('schedule_id', 'fk_line_header')
                ->references('schedule_id')->on('schedule_header')->cascadeOnDelete();
        });

        // Una fila por modelo y día
        Schema::create('schedule_daily', function (Blueprint $t) {
            $t->unsignedInteger('line_id');
            $t->date('work_date');
            $t->decimal('plan_qty', 12, 2)->default(0);
            $t->decimal('sales_plan', 14, 2)->default(0);
            $t->decimal('actual_qty', 12, 2)->default(0);
            $t->decimal('sales_actual', 14, 2)->default(0);
            $t->primary(['line_id', 'work_date']);
            $t->index('work_date', 'ix_daily_date');
            $t->foreign('line_id', 'fk_daily_line')
                ->references('line_id')->on('schedule_line')->cascadeOnDelete();
        });

        // Vistas (el orden importa: unas dependen de otras)
        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW vw_schedule_detail AS
SELECT h.week_start, h.shift, h.line, h.supervisor,
       l.model_number, l.customer, l.planning_family,
       l.sales_price, l.adjusted_rate,
       d.work_date,
       d.plan_qty, d.actual_qty,
       d.actual_qty - d.plan_qty                    AS variance_qty,
       LEAST(d.actual_qty, d.plan_qty)              AS units_on_schedule,
       d.sales_plan, d.sales_actual,
       CASE WHEN l.adjusted_rate > 0 THEN d.plan_qty   / l.adjusted_rate END AS hours_required,
       CASE WHEN l.adjusted_rate > 0 THEN d.actual_qty / l.adjusted_rate END AS hours_earned
FROM schedule_daily d
JOIN schedule_line   l ON l.line_id = d.line_id
JOIN schedule_header h ON h.schedule_id = l.schedule_id
SQL);

        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW vw_schedule_day_kpi AS
SELECT week_start, shift, line, work_date,
       SUM(plan_qty)                                         AS total_plan,
       SUM(actual_qty)                                       AS total_actual,
       SUM(sales_plan)                                       AS total_sales_plan,
       SUM(sales_actual)                                     AS total_sales_actual,
       SUM(actual_qty) - SUM(plan_qty)                       AS shift_status,
       ROUND(SUM(actual_qty)/NULLIF(SUM(plan_qty),0), 4)     AS completion_pct,
       SUM(units_on_schedule)                                AS units_on_schedule,
       ROUND(SUM(units_on_schedule)/NULLIF(SUM(plan_qty),0), 4) AS schedule_attainment,
       ROUND(1 - SUM(ABS(variance_qty))/NULLIF(SUM(plan_qty),0), 4) AS completion_accuracy,
       ROUND(SUM(hours_required), 2)                         AS hours_required,
       ROUND(SUM(hours_earned), 2)                           AS hours_earned
FROM vw_schedule_detail
GROUP BY week_start, shift, line, work_date
SQL);

        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW vw_schedule_week_kpi AS
SELECT week_start, shift, line,
       SUM(total_plan)          AS total_plan,
       SUM(total_actual)        AS total_actual,
       SUM(total_sales_plan)    AS total_sales_plan,
       SUM(total_sales_actual)  AS total_sales_actual,
       ROUND(SUM(total_actual)/NULLIF(SUM(total_plan),0), 4)        AS completion_pct,
       ROUND(SUM(units_on_schedule)/NULLIF(SUM(total_plan),0), 4)   AS schedule_attainment,
       ROUND(SUM(hours_required), 2) AS hours_required,
       ROUND(SUM(hours_earned), 2)   AS hours_earned,
       CASE WHEN SUM(total_actual) = 0 THEN 'SIN CAPTURA'
            WHEN SUM(units_on_schedule)/NULLIF(SUM(total_plan),0) >= 0.98 THEN 'GREEN'
            WHEN SUM(units_on_schedule)/NULLIF(SUM(total_plan),0) >= 0.95 THEN 'YELLOW'
            ELSE 'RED' END AS status
FROM vw_schedule_day_kpi
GROUP BY week_start, shift, line
SQL);

        DB::statement(<<<'SQL'
CREATE OR REPLACE VIEW vw_model_week AS
SELECT week_start, shift, line, model_number, customer, planning_family,
       SUM(plan_qty) AS plan_qty, SUM(actual_qty) AS actual_qty,
       SUM(sales_plan) AS sales_plan, SUM(sales_actual) AS sales_actual,
       SUM(units_on_schedule) AS units_on_schedule,
       ROUND(SUM(units_on_schedule)/NULLIF(SUM(plan_qty),0), 4) AS attainment
FROM vw_schedule_detail
GROUP BY week_start, shift, line, model_number, customer, planning_family
SQL);
    }

    public function down(): void
    {
        foreach (['vw_model_week', 'vw_schedule_week_kpi', 'vw_schedule_day_kpi', 'vw_schedule_detail'] as $v) {
            DB::statement("DROP VIEW IF EXISTS {$v}");
        }
        Schema::dropIfExists('schedule_daily');
        Schema::dropIfExists('schedule_line');
        Schema::dropIfExists('schedule_header');
    }
};
