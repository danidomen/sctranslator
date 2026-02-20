<?php

namespace App\Console\Commands;

use App\Models\TranslationAccount;
use App\Models\TranslationAccountLocaleCache;
use App\Models\TranslationAccountRecord;
use App\Models\TranslationAccountUser;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupInactiveTranslationAccounts extends Command
{
    protected $signature = 'translation-accounts:cleanup-inactive
                            {--months=6 : Number of months of inactivity before deletion}
                            {--dry-run : List accounts without deleting}';

    protected $description = 'Delete translation accounts and their records that have had no updates in the specified months';

    public function handle(): int
    {
        $months = (int) $this->option('months');
        $dryRun = $this->option('dry-run');
        $cutoffDate = now()->subMonths($months);

        $inactiveAccountIds = DB::table('translation_account_records')
            ->select('id_account')
            ->groupBy('id_account')
            ->havingRaw('MAX(updated_at) < ?', [$cutoffDate])
            ->pluck('id_account');

        if ($inactiveAccountIds->isEmpty()) {
            $this->info("No translation accounts found with last update older than {$months} months.");
            return self::SUCCESS;
        }

        $accounts = TranslationAccount::whereIn('id_account', $inactiveAccountIds)->get();

        if ($dryRun) {
            $this->warn("[DRY RUN] Would delete {$accounts->count()} account(s):");
            foreach ($accounts as $account) {
                $recordsCount = TranslationAccountRecord::where('id_account', $account->id_account)->count();
                $this->line("  - ID {$account->id_account}: {$account->account_name} ({$recordsCount} records)");
            }
            return self::SUCCESS;
        }

        $deletedAccounts = 0;
        $deletedRecords = 0;
        $deletedMembers = 0;

        foreach ($accounts as $account) {
            $recordsCount = TranslationAccountRecord::where('id_account', $account->id_account)->count();
            $membersCount = TranslationAccountUser::where('account_id', $account->id_account)->count();

            TranslationAccountRecord::where('id_account', $account->id_account)->delete();
            TranslationAccountUser::where('account_id', $account->id_account)->delete();
            TranslationAccountLocaleCache::where('id_account', $account->id_account)->delete();
            $account->delete();

            $deletedAccounts++;
            $deletedRecords += $recordsCount;
            $deletedMembers += $membersCount;

            $this->info("Deleted: {$account->account_name} (ID {$account->id_account}) - {$recordsCount} records, {$membersCount} members");
        }

        $this->info("Cleanup complete: {$deletedAccounts} account(s), {$deletedRecords} record(s), {$deletedMembers} member(s) removed.");
        return self::SUCCESS;
    }
}
