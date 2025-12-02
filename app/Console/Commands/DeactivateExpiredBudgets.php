<?php

namespace App\Console\Commands;

use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DeactivateExpiredBudgets extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:deactivate-expired-budgets';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Deactivate budgets whose end_date has passed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today();

        $expired = Budget::where('active', true)
            ->where('end_date', '<', $today)
            ->update(['active' => false]);

        $this->info("$expired budgets deactivated");
        return 0;
    }
}
