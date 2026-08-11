<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ProcessAutoPayroll extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payroll:process-auto';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process automated and hybrid payroll runs based on account settings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now();
        $dayOfMonth = $today->day;
        $currentTime = $today->format('H:i');

        $accounts = \App\Models\Account::whereIn('payroll_mode', ['auto', 'hybrid'])
            ->orWhereNotNull('settings')
            ->get();

        foreach ($accounts as $account) {
            $settings = $account->settings ?? [];
            $mode = $account->payroll_mode ?? $settings['payroll_mode'] ?? 'manual';

            if ($mode === 'manual') continue;

            $runDay = $account->auto_payroll_day ?? $settings['auto_payroll_day'] ?? 25;
            $runTime = $account->auto_payroll_time ?? $settings['auto_payroll_time'] ?? '00:00';

            // Check if it's the right day
            if ($runDay == 'last') {
                if ($dayOfMonth != $today->endOfMonth()->day) continue;
            } else {
                if ($dayOfMonth != $runDay) continue;
            }

            if ($currentTime !== substr($runTime, 0, 5)) continue;
            
            $this->info("Processing payroll for account: {$account->name} (Mode: {$mode})");

            // Check if payroll already exists for this month
            $payrollMonth = $today->copy()->startOfMonth();
            $existing = \App\Models\PayrollRun::where('account_id', $account->id)
                ->where('payroll_month', $payrollMonth)
                ->first();

            if ($existing) {
                $this->warn("Payroll for {$payrollMonth->format('F Y')} already exists for {$account->name}. Skipping.");
                continue;
            }

            // Create payroll run
            $payrollRun = \App\Models\PayrollRun::create([
                'uuid' => (string) \Illuminate\Support\Str::uuid(),
                'account_id' => $account->id,
                'payroll_month' => $payrollMonth,
                'payment_date' => $today->copy()->endOfMonth(), // Default to end of month
                'run_mode' => $mode,
                'status' => 'processing',
                'processed_by' => null // System processed
            ]);

            // Process payroll
            $engine = new \App\Services\PayrollEngine($account->id, $payrollRun);
            $result = $engine->run();

            if ($result['success']) {
                $this->info("Successfully processed payroll for {$account->name}");
                
                // If auto mode and auto-approve is on, approve it
                $autoApprove = $account->auto_approve_payroll ?? $settings['auto_approve_payroll'] ?? false;
                if ($mode === 'auto' && $autoApprove) {
                    $payrollRun->approve(null); // System approved
                    $this->info("Auto-approved payroll for {$account->name}");
                }
            } else {
                $this->error("Failed to process payroll for {$account->name}: " . $result['message']);
            }
        }
    }
}
