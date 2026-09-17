<?php

namespace App\Console\Commands;

use App\Models\Account;
use App\Models\Collection;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReconcileAccountCollections extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'accounts:reconcile-collections {--branch= : Optional branch ID to limit reconciliation to a specific branch}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reconcile account paid_amount and remaining_amount fields from actual collection records.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $branchId = $this->option('branch');

        $query = Account::with('lead');

        if ($branchId) {
            $query->whereHas('lead', function ($q) use ($branchId) {
                $q->where('branch_id', $branchId);
            });
        }

        $count = $query->count();
        if ($count === 0) {
            $this->info('No accounts found for reconciliation.');
            return 0;
        }

        $this->info("Reconciling {$count} account(s)...");
        $bar = $this->output->createProgressBar($count);
        $bar->start();

        $updated = 0;
        foreach ($query->cursor() as $account) {
            $collectionTotal = Collection::where('account_id', $account->id)->sum('amount') ?? 0;
            $remainingAmount = max(0, $account->survey_amount - $collectionTotal);
            $paymentStatus = $collectionTotal >= $account->survey_amount ? 'completed' : ($collectionTotal > 0 ? 'partial' : 'pending');

            $needsUpdate = false;
            $data = [];

            if ((float) $account->paid_amount !== (float) $collectionTotal) {
                $data['paid_amount'] = $collectionTotal;
                $needsUpdate = true;
            }

            if ((float) $account->remaining_amount !== (float) $remainingAmount) {
                $data['remaining_amount'] = $remainingAmount;
                $needsUpdate = true;
            }

            if ($account->payment_status !== $paymentStatus) {
                $data['payment_status'] = $paymentStatus;
                $needsUpdate = true;
            }

            if ($needsUpdate) {
                $account->update($data);
                $updated++;
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("Reconciled {$updated} account(s) out of {$count}.");

        return 0;
    }
}
