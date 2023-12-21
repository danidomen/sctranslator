<?php

namespace App\Console\Commands;

use App\Models\TranslationAccountLocaleCache;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class GenerateCacheData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate data for cache';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        DB::table('translation_locales as tl')
        ->leftJoin(DB::raw('(SELECT locale, COUNT(*) as record_count, MAX(updated_at) as last_update FROM translation_records GROUP BY locale) as tr'), 'tl.locale', '=', 'tr.locale')
        ->update(['tl.cache_records' => DB::raw('IFNULL(tr.record_count, 0)'), 'tl.cache_last_update' => DB::raw('tr.last_update')]);

        $dateSevenDaysAgo = Carbon::now()->subDays(7)->toDateTimeString();

        // Realizar la actualización en una sola consulta
        DB::table('translation_locales as tl')
            ->leftJoin(DB::raw("(SELECT locale, COUNT(*) as record_count FROM translation_records WHERE updated_at >= '{$dateSevenDaysAgo}' GROUP BY locale) as tr"), 'tl.iso', '=', 'tr.locale')
            ->update(['tl.cache_records_last_7_days' => DB::raw('IFNULL(tr.record_count, 0)')]);



        $countsByAccountAndLocale = DB::table('translation_account_records')
            ->select('id_account', 'locale', DB::raw('COUNT(*) as record_count'), DB::raw('MAX(updated_at) as last_update'))
            ->groupBy('id_account', 'locale')
            ->get();

        $cachedAccountLocales = [];
        foreach ($countsByAccountAndLocale as $count) {
            $cachedAccountLocales[] = [
                'id_account' => $count->id_account,
                'locale' => $count->locale,
                'records' => $count->record_count,
                'last_update' => $count->last_update,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        TranslationAccountLocaleCache::upsert(
            $cachedAccountLocales, 
            ['id_account', 'locale'], 
            ['records', 'last_update', 'updated_at']
        );


        $countsByAccountAndLocaleLast7Days = DB::table('translation_account_records')
            ->select('id_account', 'locale', DB::raw('COUNT(*) as record_count'), DB::raw('MAX(updated_at) as last_update'))
            ->where('updated_at', '>=', $dateSevenDaysAgo)
            ->groupBy('id_account', 'locale')
            ->get();

        $cachedAccountLocales = [];
        foreach ($countsByAccountAndLocaleLast7Days as $count) {
            $cachedAccountLocales[] = [
                'id_account' => $count->id_account,
                'locale' => $count->locale,
                'last_7_days_records' => $count->record_count,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }

        TranslationAccountLocaleCache::upsert(
            $cachedAccountLocales, 
            ['id_account', 'locale'], 
            ['last_7_days_records', 'updated_at']
        );

        $this->info('Registros estadísticos actualizados');
    }
}
