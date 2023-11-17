<?php

namespace App\Http\Controllers;

use App\Models\TranslationAccount;
use App\Models\TranslationAccountRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TranslationRecord;
use Exception;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $token = '';
        $hash = '';
        $url = 'global';
        $data = json_decode($request->cookie('translationAccount'), true);
        $title = __('global.global_translations');
        if ($data) {
            $token = $data['token_admin'];
            $hash = $data['hash'];
            $account = TranslationAccount::where('translation_hash', '=', $hash)->first();
            if ($account) {
                $title = 'Translations: '.$account->account_name;
                $url = $hash.'/'.$token;
            } else {
                $token = false;
                $hash = 'global';
            }
        } else {
            $ip = $request->ip();
            $account = TranslationAccount::where('ips', 'LIKE', "%$ip%")->first();
            if ($account) {
                $token = $account->admin_token;
                $hash = $account->translation_hash;
                $title = 'Translations: '.$account->account_name;
                $url = $hash.'/'.$token;
                $cookieValue = json_encode([
                    'token_admin' => $token,
                    'hash' => $hash
                ]);
                $this->generateTranslationCookie($cookieValue);
            }
        }

        $last7Days = now()->subDays(7)->toDateString();
        $customDate = '2023-10-17';

        $records = TranslationRecord::select(DB::raw('COUNT(*) as no_records'), 'locale', DB::raw('MAX(updated_at) as last_update'))
            ->where('updated_at', '>=', $last7Days)
            ->where('updated_at', '>', $customDate)
            ->groupBy('locale')
            //->orderBy(DB::raw('COUNT(*)'), 'DESC')
            ->orderBy('last_update', 'DESC')
            ->get();

        //$query = vsprintf(str_replace(array('?'), array('\'%s\''), $records->toSql()), $records->getBindings());
        //dump($query);
        $viewData = [
            'hash' => $hash, 
            'token_admin' => $token, 
            'url' => $url, 
            'title' => $title, 
            'last_global_updated' => $records,
            'locales' => $this->translationLocales()
        ];

        return view('welcome', $viewData);
    }

    public function edit(Request $request, $locale, $hash, $token_admin = null){
        $template = 'tables.index';
        $catalog_name = 'Global';
        $cookie = false;
        $is_admin = false;
        $edit_global = false;
        
        if (!in_array($locale, $this->validLocales())) {
            $locale = 'en';
        }
        
        if ($hash != 'global') {
            $account = TranslationAccount::where('translation_hash', '=', $hash)->first();
            if ($account) {
                $catalog_name = $account->account_name;
                if ($token_admin && $token_admin == $account->admin_token) {
                    $is_admin = true;
                }else{
                    $token_admin = false;
                }
            }else{
                $hash = 'global';
                $token_admin = false;
            }
        }
        if ($is_admin && $account) {
            $template = 'tables.admin';

            $admin = $request->input('admin');
            if($admin && $admin == 'danidomen'){
                $edit_global = true;
            } 

            $cookieValue = json_encode([
                'token_admin' => $account->admin_token,
                'hash' => $account->translation_hash,
                'edit_global' => $edit_global,
            ]);
            // Crear cookie
            $cookie = $this->generateTranslationCookie($cookieValue);
        }
        $response = new \Illuminate\Http\Response(view($template, ['hash' => $hash, 'token_admin' => $token_admin, 'locale' => $locale, 'catalog_name' => $catalog_name]));
        if ($cookie) {
            $response->withCookie($cookie);
        }
        return $response;
        //return view($template, ['hash' => $hash, 'token_admin' => $token_admin, 'locale' => $locale])->withCookie($cookie);
    }

    public function queryData(Request $request){
        $result = [
            'status' => 'error',
            'message' => 'undefined'
        ];

        $translatedRecords = $this->getTranslationsRecordsQuery($request);
        //$query = vsprintf(str_replace(array('?'), array('\'%s\''), $translatedRecords->toSql()), $translatedRecords->getBindings());
        //dump($query);
        $translatedRecords = $translatedRecords->paginate((int)$request->input('per_page', 1000), ['*'], 'page', (int)$request->input('page', 1));

        $result = [
            'status' => 'success',
            'message' => $translatedRecords
        ];
        
        return response()->json($result);
    }

    public function setData(Request $request){
        $result = [
            'status' => 'error',
            'message' => 'undefined'
        ];
        $cookie = json_decode($request->cookie('translationAccount'), true);
        $id_account = 0;
        $locale = $request->input('locale');
        if ($tag = $request->input('tag')) {
            if ($locale && in_array($locale, $this->validLocales())) {
                if ($hash = $request->input('hash')) {
                    $account = TranslationAccount::where('translation_hash', '=', $hash)
                                                    ->first();
                    if ($account) {
                        if ($admin_token = $request->input('token_admin')) {
                            if ($admin_token == $account->admin_token) {
                                $id_account = $account->id_account;
                                if($cookie && isset($cookie['edit_global']) && $cookie['edit_global']){
                                    TranslationRecord::updateOrCreate([
                                        'tag' => $tag,
                                        'locale' => $locale,
                                    ], [
                                        'value' => $request->input('value'),
                                        'locked' => true
                                    ]);
                                }
                                $record = TranslationAccountRecord::updateOrCreate([
                                    'id_account' => $id_account,
                                    'tag' => $tag,
                                    'locale' => $locale,
                                ], [
                                    'value' => $request->input('value')
                                ]);
                                if ($record) {
                                    $result = [
                                        'status' => 'success',
                                        'message' => $record
                                    ];
                                } else {
                                    $result = [
                                        'status' => 'error',
                                        'message' => 'record_not_created'
                                    ];
                                }
                            } else {
                                $result = [
                                    'status' => 'error',
                                    'message' => 'invalid_admin_token'
                                ];
                            }
                        }else{
                            $result = [
                                'status' => 'error',
                                'message' => 'admin_token_required'
                            ];
                        }
                    }
                } else {
                    $result = [
                        'status' => 'error',
                        'message' => __('errors.hash_required')
                    ];
                }
            } else {
                $result = [
                    'status' => 'error',
                    'message' => 'tag_required'
                ];
            }
        } else {
            $result = [
                'status' => 'error',
                'message' => 'valid_locale_required'
            ];
        }
        
        return response()->json($result);
    }

    public function createAccount(Request $request){
        $result = [
            'status' => 'error',
            'message' => 'undefined'
        ];
        $ip = $request->ip();

        $cookie = false;

        if (TranslationAccount::where('ips', 'LIKE', "%$ip%")->count() < 5) {
            if ($name = $request->input('name')) {
                $account = new TranslationAccount();
                $account->account_name = $name;
                $account->ips = json_encode([$ip]);
                $account->translation_hash = md5('hash_'.microtime());
                $account->admin_token = md5('admin_'.microtime());
                $account->review_token = md5('review_'.microtime());
                $account->last_generated = date('Y-m-d H:i:s');
                if ($account->save()) {
                    $result = [
                        'status' => 'success',
                        'message' => $account
                    ];

                    $cookieValue = json_encode([
                        'token_admin' => $account->admin_token,
                        'hash' => $account->translation_hash
                    ]);
                    // Crear cookie
                    $cookie = $this->generateTranslationCookie($cookieValue);
                    if ($copycat = $request->input('copycat')) {
                        $account_copy = TranslationAccount::where('translation_hash', '=', $copycat)
                                                    ->first();
                        if ($account_copy) {
                            DB::statement(sprintf("
                                INSERT INTO translation_account_records (id_account, locale, tag, value, created_at, updated_at)
                                SELECT %d, locale, tag, value, created_at, updated_at
                                FROM translation_account_records
                                WHERE id_account = %d  
                            ",(int) $account->id, (int) $account_copy->id));
                        }                         
                    }
                }else{
                    $result = [
                        'status' => 'error',
                        'message' => 'account_not_created'
                    ];
                }
            }else{
                $result = [
                    'status' => 'error',
                    'message' => 'account_name_required'
                ];
            }
        }else{
            $result = [
                'status' => 'error',
                'message' => 'account_limit_reached'
            ];
        }
        $response = response()->json($result);
        if ($cookie) {
            $response->withCookie($cookie);
        }
        return $response;
    }

    public function download(Request $request) {
        $locale = $request->input('locale');
        if (!$locale || !in_array($locale, $this->validLocales())) {
            $locale = 'en';
        }

        $translatedRecords = $this->getTranslationsRecordsQuery($request);

        $translatedRecords = $translatedRecords->get();

        $fileContent = '';
        foreach ($translatedRecords as $record) {
            $value = $record->account_value != '' ? $record->account_value : ($record->local_value != '' ? $record->local_value : $record->original_value);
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
            ->header('Content-Disposition', 'attachment; filename=' . $filename);
    }

    public function upload(Request $request)
    {
        $result = [
            'status' => 'error',
            'message' => 'undefined'
        ];

        try{
            $locale = $request->input('locale');
            if ($locale && in_array($locale, $this->validLocales())) {
                if ($hash = $request->input('hash')) {
                    $account = TranslationAccount::where('translation_hash', '=', $hash)
                                                    ->first();
                    if ($account) {
                        if ($admin_token = $request->input('token_admin')) {
                            if ($admin_token == $account->admin_token) {
                                $id_account = $account->id_account;
                                // Validar archivo
                                $validator = Validator::make($request->all(), [
                                    'translationFile' => [
                                        'required',
                                        'max:16386',
                                        'mimes:txt,ini',
                                        function ($attribute, $value, $fail) {
                                            if (!in_array($value->getClientOriginalExtension(), ['txt', 'ini'])) {
                                                $fail($attribute.' must be a file of type: txt, ini.');
                                            }
                                        },
                                    ]
                                ]);
                                
                                if (!$validator->fails()) {
    
                                    // Guardar archivo temporalmente
                                    $filePath = $request->file('translationFile')->store('temp');
    
                                    // Leer y procesar archivo
                                    $fileContents = Storage::get($filePath);
                                    // Eliminar archivo temporal
                                    Storage::delete($filePath);
    
                                    $lines = explode("\n", $fileContents);
    
                                    $chunks = array_chunk($lines, 1000);
                                    $date = now();
                                    $processed = 0;
                                    foreach ($chunks as &$chunk) {
                                        $translations = [];
                                        $tags = [];
                                        foreach ($chunk as $line) {
                                            if(!empty(trim($line))){
                                                $parts = explode('=', $line, 2);
                                                if (count($parts) < 2) {
                                                    continue;
                                                }
                                                $record_tag = trim($parts[0]);
                                                $record_value = $parts[1];
                                            }
                                            $tags[] = $record_tag;
                                            $translations[] = [
                                                'id_account' => $id_account,
                                                'locale' => $locale,
                                                'tag' => $record_tag,
                                                'value' => \UConverter::transcode($record_value, 'UTF-8', 'UTF-8'),
                                                'created_at' => $date,
                                                'updated_at' => $date
                                            ];
                                            $processed++;
                                        }

                                        $existingValues = TranslationAccountRecord::where('id_account', $id_account)
                                            ->where('locale', $locale)
                                            ->whereIn('tag', $tags) 
                                            ->pluck('value')
                                            ->toArray();

                                        $filteredTranslations = array_filter($translations, function ($newTranslation) use ($existingValues) {
                                            return !in_array($newTranslation['value'], $existingValues);
                                        });
                                       
                                        TranslationAccountRecord::upsert(
                                            $filteredTranslations,
                                            ['tag', 'locale', 'id_account'],
                                            ['value', 'updated_at']
                                        );
                                        $chunk = [];
                                    }
                                    
                                    $inserted = TranslationAccountRecord::where('updated_at', '=', $date)->count();
    
                                    $deleted = TranslationAccountRecord::where('locale', $locale)
                                        ->where('id_account', $id_account)
                                        ->whereNotIn('tag', function($query) {
                                            $query->select('tag')
                                                ->from(with(new TranslationRecord)->getTable())
                                                ->where('locale', 'en');
                                    })->delete();
    
                                    $total = $inserted - $deleted;
    
                                    if ($processed > 0) {
                                        $result = [
                                            'status' => 'success',
                                            'message' => [
                                                'count' => $total,
                                                'processed' => $processed,
                                                'deleted' => $deleted,
                                                'inserted' => $inserted
                                            ]
                                        ];
                                    } else {
                                        $result = [
                                            'status' => 'error',
                                            'message' => 'not_valid_tags_found'
                                        ];
                                    }
                                } else {
                                    $result = [
                                        'status' => 'error',
                                        'message' => implode('<br>', $validator->errors()->all())
                                    ];
                                }
                            } else {
                                $result = [
                                    'status' => 'error',
                                    'message' => 'invalid_admin_token'
                                ];
                            
                            }
                        } else {
                            $result = [
                                'status' => 'error',
                                'message' => 'admin_token_required'
                            ];
                        
                        }
                    } else {
                        $result = [
                            'status' => 'error',
                            'message' => 'account_not_found'
                        ];
                    }
                } else {
                    $result = [
                        'status' => 'error',
                        'message' => __('errors.hash_required')
                    ];
                
                }
            } else {
                $result = [
                    'status' => 'error',
                    'message' => 'valid_locale_required'
                ];
            }
        }catch(\Exception $e){
            $result = [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }

        

        return response()->json($result);
    }

    private function getTranslationsRecordsQuery(Request $request) {
        $orderby = $request->input('orderby');
        $filters = $request->input('filters');
        $locale = $request->input('locale');
        $searchText = $request->input('search', '');
        $excludeText = $request->input('exclude', '');

        if (!$locale || !in_array($locale, $this->validLocales())) {
            $locale = 'en';
        }

        $id_account = 0; 
        if ($hash = $request->input('hash')) {
            $account = TranslationAccount::where('translation_hash', '=', $hash)->first();
            if ($account) {
                $id_account = $account->id_account;
            }
        }
        
        $translatedRecords = TranslationRecord::select(
            'translation_records.id_record as id_ori',
            'translation_records.tag as original_tag',
            'translation_records.value as original_value',
            'translation_records.updated_at as original_updated',
            DB::raw('COALESCE(rl.id_record, "") as id_loc'),
            DB::raw('COALESCE(ar.id_account_record, "") as id_acc'),
            DB::raw('COALESCE(rl.value, "") as local_value'),
            DB::raw('COALESCE(ar.value, "") as account_value'),
            DB::raw('COALESCE(rl.updated_at, "") as local_updated'),
            DB::raw('COALESCE(ar.updated_at, "") as account_updated'),
        )
        ->leftJoin('translation_records as rl', function ($join) use ($locale) {
            $join->on('translation_records.tag', '=', 'rl.tag')
                 ->where('rl.locale', '=', $locale);
        })
        ->leftJoin('translation_account_records as ar', function ($join) use ($locale, $id_account) {
            $join->on('translation_records.tag', '=', 'ar.tag')
                 ->where('ar.locale', '=', $locale)
                 ->where('ar.id_account', '=', $id_account);
        })
        ->where('translation_records.locale', '=', 'en');

        if (!empty($searchText)) {
            $translatedRecords->where(function($query) use ($searchText) {
                $query->where('translation_records.tag', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('translation_records.value', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('rl.value', 'LIKE', '%' . $searchText . '%')
                    ->orWhere(DB::raw('COALESCE(ar.value, "")'), 'LIKE', '%' . $searchText . '%');
            });
        }
        if (!empty($excludeText)) {
            $translatedRecords->where('translation_records.tag', 'NOT LIKE', '%' . $excludeText . '%')
                ->where('translation_records.value', 'NOT LIKE', '%' . $excludeText . '%')
                ->where(DB::raw('COALESCE(rl.value, "")'), 'NOT LIKE', '%' . $excludeText . '%')
                ->where(DB::raw('COALESCE(ar.value, "")'), 'NOT LIKE', '%' . $excludeText . '%');
        }
        if ($filters) {
            foreach ($filters as $filter => $val){
                if ($val == 'true' && in_array($filter, $this->validFilters())) {
                    if ($filter == 'reviewed') {
                        $translatedRecords->where('ar.value', '!=', '');
                    }
                    if ($filter == 'pending') {
                        $translatedRecords->where(function ($query) {
                            $query->where('ar.value', '=', '')
                                  ->orWhereNull('ar.value');
                        })->where('translation_records.value', '!=', '');
                    }
                    if ($filter == 'empty') {
                        $translatedRecords->where(function($query) {
                            $query->where(function($q1) {
                                $q1->where('rl.value', '=', '')
                                   ->orWhereNull('rl.value');
                            })
                            ->where(function($q2) {
                                $q2->where('ar.value', '!=', '')
                                    ->orWhereNull('ar.value');
                            });
                        })->where('translation_records.value', '!=', '');
                    }
                    if ($filter == 'modified') {
                        /*$latestUpdatedAt = TranslationRecord::where('locale', 'en')
                        ->max('updated_at');
                        $translatedRecords->where('rl.value', '!=', '')
                        ->where('rl.updated_at','<=',$latestUpdatedAt)
                        ->where('translation_records.updated_at','>=',$latestUpdatedAt);*/
                        $translatedRecords->where('rl.value', '!=', '')
                        ->where('rl.updated_at','<',DB::raw('translation_records.updated_at'));

                    }
                }
            }
        }
        if ($orderby) {
            switch($orderby) {
                case 'original': 
                    $translatedRecords->orderBy('original_updated', 'DESC');
                    break;
                case 'local':
                    $translatedRecords->orderBy('local_updated', 'DESC');
                    break;
                case 'account':
                    $translatedRecords->orderBy('account_updated', 'DESC');
                    break;
                default:
            }
        }
        //$query = vsprintf(str_replace(array('?'), array('\'%s\''), $translatedRecords->toSql()), $translatedRecords->getBindings());
        //dump($query);

        return $translatedRecords;
    }

    private function generateTranslationCookie($cookieValue) {
        return Cookie::make(
            'translationAccount',      // Nombre de la cookie
            $cookieValue,              // Valor de la cookie
            60 * 24 * 365,                        // Duración (60 minutos)
            null,                      // Ruta
            null,                      // Dominio
            true,                      // Secure (https)
            true                       // HttpOnly
        );
    }

    private function validFilters(){
        return [
            'modified',
            'empty',
            'pending',
            'reviewed',
        ];
    }

    private function translationLocales () {
        return [
            'en' =>  [
                'iso' => 'en',
                'name' => 'English',
                'icon' => 'en',
                'country' => 'Game Original',
                'supported' => true,
                'translated' => true,
            ],
            'de' =>  [
                'iso' => 'de',
                'name' => 'German',
                'icon' => 'de',
                'country' => 'Germany',
                'supported' => true,
                'translated' => true,
            ],
            'pl' =>  [
                'iso' => 'pl',
                'name' => 'Polish',
                'icon' => 'pl',
                'country' => 'Poland',
                'supported' => true,
                'translated' => false,
            ],
            'fr' =>  [
                'iso' => 'fr',
                'name' => 'French',
                'icon' => 'fr',
                'country' => 'France',
                'supported' => true,
                'translated' => true,
            ],
            'es' =>  [
                'iso' => 'es',
                'name' => 'Spanish',
                'icon' => 'es',
                'country' => 'Spain',
                'supported' => true,
                'translated' => true,
            ],
            'es_mx' =>  [
                'iso' => 'es_mx',
                'name' => 'Spanish',
                'icon' => 'es_mx',
                'country' => 'Latin America',
                'supported' => true,
                'translated' => true,
            ],
            'br' =>  [
                'iso' => 'br',
                'name' => 'Portuguese',
                'icon' => 'br',
                'country' => 'Brasil',
                'supported' => true,
                'translated' => true,
            ],
            'it' =>  [
                'iso' => 'it',
                'name' => 'Italian',
                'icon' => 'it',
                'country' => 'Italy',
                'supported' => true,
                'translated' => true,
            ],
            'kr' =>  [
                'iso' => 'kr',
                'name' => 'Korean',
                'icon' => 'kr',
                'country' => 'South Korea',
                'supported' => true,
                'translated' => false,
            ],
            'jp' =>  [
                'iso' => 'jp',
                'name' => 'Japanese',
                'icon' => 'jp',
                'country' => 'Japan',
                'supported' => true,
                'translated' => false,
            ],
            'cn_simplified' =>  [
                'iso' => 'cn_simplified',
                'name' => 'Chinese',
                'icon' => 'cn',
                'country' => 'Simplified',
                'supported' => true,
                'translated' => false,
            ],
            'cn_traditional' =>  [
                'iso' => 'cn_traditional',
                'name' => 'Chinese',
                'icon' => 'cn',
                'country' => 'Traditional',
                'supported' => true,
                'translated' => true,
            ],
            'ru' =>  [
                'iso' => 'ru',
                'name' => 'Russian',
                'icon' => 'ru',
                'country' => 'Russia',
                'supported' => false,
                'translated' => false,
            ],
            'nl' =>  [
                'iso' => 'nl',
                'name' => 'Dutch',
                'icon' => 'nl',
                'country' => 'Netherlands',
                'supported' => false,
                'translated' => false,
            ],
            'ee' =>  [
                'iso' => 'ee',
                'name' => 'Estonian',
                'icon' => 'ee',
                'country' => 'Estonia',
                'supported' => false,
                'translated' => false,
            ],
            'es_ca' =>  [
                'iso' => 'es_ca',
                'name' => 'Catalan',
                'icon' => 'es_ca',
                'country' => 'Spain',
                'supported' => false,
                'translated' => false,
            ],
        ];
    }

    public function validLocales(){
        return array_keys($this->translationLocales());
    }
}
