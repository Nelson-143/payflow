<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        DB::table('payroll_runs')
            ->where(function ($query) {
                $query->whereNull('period_start')
                    ->orWhereNull('period_end');
            })
            ->orderBy('id')
            ->chunkById(100, function ($runs) {
                foreach ($runs as $run) {
                    $month = Carbon::parse($run->payroll_month);

                    DB::table('payroll_runs')
                        ->where('id', $run->id)
                        ->update([
                            'period_start' => $run->period_start ?: $month->copy()->startOfMonth()->toDateString(),
                            'period_end' => $run->period_end ?: $month->copy()->endOfMonth()->toDateString(),
                        ]);
                }
            });

        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->dropUnique('payroll_runs_account_id_payroll_month_unique');
            $table->unique(['account_id', 'period_start', 'period_end'], 'payroll_runs_account_period_unique');
            $table->index(['account_id', 'payroll_month', 'period_start'], 'payroll_runs_account_month_period_idx');
        });
    }

    public function down(): void
    {
        Schema::table('payroll_runs', function (Blueprint $table) {
            $table->dropUnique('payroll_runs_account_period_unique');
            $table->dropIndex('payroll_runs_account_month_period_idx');
            $table->unique(['account_id', 'payroll_month'], 'payroll_runs_account_id_payroll_month_unique');
        });
    }
};
