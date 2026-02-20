<?php

namespace App\Http\Controllers;

use App\Helpers\GeneralHelper;
use App\Models\TranslationAccount;
use App\Models\TranslationAccountUser;
use App\Models\TranslationLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TranslationRecord;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use League\Csv\Reader;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $token = '';
        $hash = '';
        $url = 'global';
        $data = json_decode($request->cookie('translationAccount'), true);
        $title = __('global.global_translations');

        

        $records = Cache::remember('last_global_updated_v2', 60 * 60, function () {
            $last7Days = now()->subDays(7)->toDateString();
            $customDate = '2023-10-17';

            $fresh_records = TranslationLocale::select(DB::raw('cache_records_last_7_days as no_records'), 'locale', DB::raw('cache_last_update as last_update'))
            ->where('cache_last_update', '>=', $last7Days)
            ->where('cache_last_update', '>', $customDate)
            ->groupBy('locale')
            ->orderBy('last_update', 'DESC')
            ->get();
            return $fresh_records;
        }); 
        

        //$query = vsprintf(str_replace(array('?'), array('\'%s\''), $records->toSql()), $records->getBindings());
        //dump($query);
        $viewData = [
            'hash' => $hash, 
            'token_admin' => $token, 
            'url' => $url, 
            'title' => $title, 
            'last_global_updated' => $records,
            'locales' => GeneralHelper::translationLocales(),
            'last_ten' => $this->getLastTenTranslationsAccounts(),
        ];

        return view('welcome', $viewData);
    }

    private function getLastTenTranslationsAccounts()
    {
        $topTen = Cache::remember('last_ten_v2', 60 * 60, function () {
            $topTen = TranslationAccount::getAllAccountsCatalogsInfo(10);
            return $topTen;
        });
        return $topTen;
    }

    public function publicCatalogs()
    {
        $catalogs = Cache::remember('public_catalogs_v2', 60 * 60, function () {
            $catalogs = TranslationAccount::getAllAccountsCatalogsInfo();
            return $catalogs;
        });

        return view('public-catalogs', ['catalogs' => $catalogs]);
    }

    public function edit(Request $request, $locale, $hash, $token_admin = null)
    {
        $template = 'tables.index';
        $catalog_name = __('global.global_title');
        $cookie = false;
        $is_admin = false;
        $edit_global = false;
        $account = null;

        if (!in_array($locale, GeneralHelper::validLocales())) {
            $locale = 'en';
        }

        if ($hash != 'global') {
            $account = TranslationAccount::where('translation_hash', '=', $hash)->first();
            if ($account) {
                $catalog_name = $account->account_name;

                $hasToken = $token_admin && ($token_admin === $account->admin_token || $token_admin === $account->review_token);

                if ($hasToken && !auth()->check()) {
                    return redirect()->route('edit.login_required', [
                        'redirect' => "/edit/{$locale}/{$hash}/{$token_admin}",
                    ]);
                }

                if (auth()->check()) {
                    $pivot = $account->accountUsers()->where('user_id', auth()->id())->first();
                    if ($pivot && $pivot->canEdit()) {
                        $is_admin = true;
                        $token_admin = $account->admin_token ?? $account->review_token ?? 'session';
                    } elseif ($hasToken) {
                        $role = ($token_admin === $account->admin_token) ? TranslationAccountUser::ROLE_ADMIN : TranslationAccountUser::ROLE_EDITOR;
                        TranslationAccountUser::firstOrCreate(
                            ['account_id' => $account->id_account, 'user_id' => auth()->id()],
                            ['role' => $role]
                        );
                        $is_admin = true;
                        $token_admin = $account->admin_token ?? $account->review_token ?? 'session';
                    } else {
                        $token_admin = false;
                    }
                } elseif ($token_admin && $token_admin === $account->admin_token) {
                    $is_admin = true;
                } else {
                    $token_admin = false;
                }
            } else {
                $hash = 'global';
                $token_admin = false;
            }
        }

        if ($is_admin && $account) {
            $template = 'tables.admin';
            $edit_global = auth()->user()?->isGlobalAdmin() ?? false;

            $cookieValue = json_encode([
                'token_admin' => $token_admin,
                'hash' => $account->translation_hash,
                'edit_global' => $edit_global,
            ]);
            $cookie = GeneralHelper::generateTranslationCookie($cookieValue);
        }

        $response = new \Illuminate\Http\Response(view($template, ['hash' => $hash, 'token_admin' => $token_admin, 'locale' => $locale, 'catalog_name' => $catalog_name]));
        if ($cookie) {
            $response->withCookie($cookie);
        }
        if ($is_admin && $account) {
            $response->header('X-Robots-Tag', 'noindex, nofollow');
        }
        return $response;
    }

    public function editLoginRequired(Request $request)
    {
        $redirect = $request->input('redirect', route('dashboard'));

        return view('edit-login-required', ['redirect' => $redirect]);
    }

    

    public function download(Request $request) {
        $locale = $request->input('locale');
        if (!$locale || !in_array($locale, GeneralHelper::validLocales())) {
            $locale = 'en';
        }

        $translatedRecords = TranslationRecord::getTranslationsRecordsQuery($request);

        $translatedRecords = $translatedRecords->get();

        $fileContent = '';
        $ampersands = [
            '&amp;' => '&',
            '&lt;' => '<',
            '&gt;' => '>',
            '&apos;' => "'",
            '&quot;' => '"',
            '&nbsp;' => ' ',
        ];
        foreach ($translatedRecords as $record) {
            $value = $record->account_value != '' ? $record->account_value : ($record->local_value != '' ? $record->local_value : $record->original_value);
            $value = str_replace(array_keys($ampersands), array_values($ampersands), $value);
            $fileContent .= "{$record->original_tag}={$value}\n";
        }

        // Añadir BOM para UTF-8
        $bom = chr(239) . chr(187) . chr(191);
        $fileContent = $bom . $fileContent;

        // Definir el nombre del archivo que se descargará
        $date = date('YmdHis');
        $filename = "global_{$locale}_{$date}.ini.txt";

        return response($fileContent, Response::HTTP_OK)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename=' . $filename)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function sitemap(){

        $cachedUrls = Cache::remember('sitemap_data', 60 * 60, function () {
            $urls = [
                [
                    'loc' => "/",
                    'lastmod' => now()->toDateString(),
                    'changefreq' => 'hourly',
                    'priority' => '1.0'
                ],
                [
                    'loc' => "/public-catalogs",
                    'lastmod' => now()->toDateString(),
                    'changefreq' => 'hourly',
                    'priority' => '0.9'
                ]
            ];

            $catalogs = TranslationAccount::getAllAccountsCatalogsInfo();
            foreach ($catalogs as $catalog) {
                $last_update = $catalog->last_update ? Carbon::parse($catalog->last_update)->toIso8601String() : null;
                $urls[] = [
                    'loc' => "/edit/{$catalog->locale}/{$catalog->translation_hash}",
                    'lastmod' => $last_update,
                    'changefreq' => 'hourly',
                    'priority' => '0.8'
                ];
            }
            return $urls;
        });
        
        return response()->view('sitemap', ['urls' => $cachedUrls])->header('Content-Type', 'text/xml');
    }

    
}
