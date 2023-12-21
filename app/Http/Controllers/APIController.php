<?php

namespace App\Http\Controllers;

use App\Helpers\GeneralHelper;
use Illuminate\Http\Request;
use App\Models\TranslationAccount;
use App\Models\TranslationAccountRecord;
use Illuminate\Support\Facades\DB;
use App\Models\TranslationRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class APIController extends Controller
{
    public function queryData(Request $request){
        $result = [
            'status' => 'error',
            'message' => 'undefined'
        ];

        $translatedRecords = TranslationRecord::getTranslationsRecordsQuery($request);
        //$query = vsprintf(str_replace(array('?'), array('\'%s\''), $translatedRecords->toSql()), $translatedRecords->getBindings());
        //dump($query);
        $translatedRecords = $translatedRecords->paginate((int)$request->input('per_page', 1000), ['*'], 'page', (int)$request->input('page', 1));

        $result = [
            'status' => 'success',
            'message' => $translatedRecords
        ];
        
        return response()->json($result)->header('X-Robots-Tag', 'noindex, nofollow');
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
            if ($locale && in_array($locale, GeneralHelper::validLocales())) {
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
        
        return response()->json($result)->header('X-Robots-Tag', 'noindex, nofollow');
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
                    $cookie = GeneralHelper::generateTranslationCookie($cookieValue);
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
        return $response->header('X-Robots-Tag', 'noindex, nofollow');
    }

    public function upload(Request $request)
    {
        $result = [
            'status' => 'error',
            'message' => 'undefined'
        ];

        try{
            $locale = $request->input('locale');
            if ($locale && in_array($locale, GeneralHelper::validLocales())) {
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

        return response()->json($result)->header('X-Robots-Tag', 'noindex, nofollow');
    }
}
