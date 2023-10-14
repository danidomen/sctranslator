<?php

namespace App\Http\Controllers;

use App\Models\TranslationAccount;
use App\Models\TranslationAccountRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TranslationRecord;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Http\Response;

class IndexController extends Controller
{
    public function index(Request $request)
    {
        $token = '';
        $hash = '';
        $url = 'global';
        $data = json_decode($request->cookie('translationAccount'), true);
        $title = 'Global Translations';
        if ($data) {
            $token = $data['token_admin'];
            $hash = $data['hash'];
            $account = TranslationAccount::where('translation_hash', '=', $hash)->first();
            if ($account) {
                $title = 'Translations: '.$account->account_name;
            }

            $url = $hash.'/'.$token;
        }
        return view('welcome', ['hash' => $hash, 'token_admin' => $token, 'url' => $url, 'title' => $title]);
    }

    public function edit($locale, $hash, $token_admin = null){
        $template = 'tables.index';
        
        if (!in_array($locale, $this->validLocales())) {
            $locale = 'en';
        }
        $cookie = false;
        if ($token_admin) {
            //Search TranslationAccount by hash and token
            $account = TranslationAccount::where('translation_hash', '=', $hash)
                                         ->where('admin_token', '=', $token_admin)
                                         ->first();
            if ($account) {
                $template = 'tables.admin';

                $cookieValue = json_encode([
                    'token_admin' => $account->admin_token,
                    'hash' => $account->translation_hash
                ]);
                // Crear cookie
                $cookie = Cookie::make(
                    'translationAccount',      // Nombre de la cookie
                    $cookieValue,              // Valor de la cookie
                    60,                        // Duración (60 minutos)
                    null,                      // Ruta
                    null,                      // Dominio
                    true,                      // Secure (https)
                    true                       // HttpOnly
                );
            }
        }
        $response = new \Illuminate\Http\Response(view($template, ['hash' => $hash, 'token_admin' => $token_admin, 'locale' => $locale]));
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

        $locale = $request->input('locale');
        if (!$locale || !in_array($locale, $this->validLocales())) {
            $locale = 'en';
        }
        $searchText = $request->input('search', '');

        $id_account = 0; 
        if ($hash = $request->input('hash')) {
            $account = TranslationAccount::where('translation_hash', '=', $hash)->first();
            if ($account) {
                $id_account = $account->id_account;
            }
        }
        
        $translatedRecords = TranslationRecord::select(
            'translation_records.tag as original_tag',
            'translation_records.value as original_value',
            DB::raw('COALESCE(rl.value, "") as local_value'),
            DB::raw('COALESCE(ar.value, "") as account_value'),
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

        if ($searchText) {
            $translatedRecords->where(function($query) use ($searchText) {
                $query->where('translation_records.tag', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('translation_records.value', 'LIKE', '%' . $searchText . '%')
                    ->orWhere('rl.value', 'LIKE', '%' . $searchText . '%')
                    ->orWhere(DB::raw('COALESCE(ar.value, "")'), 'LIKE', '%' . $searchText . '%');
            });
        }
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
                        'message' => 'hash_required'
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
                'message' => 'locale_required'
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
                    $cookie = Cookie::make(
                        'translationAccount',      // Nombre de la cookie
                        $cookieValue,              // Valor de la cookie
                        60,                        // Duración (60 minutos)
                        null,                      // Ruta
                        null,                      // Dominio
                        true,                      // Secure (https)
                        true                       // HttpOnly
                    );
                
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
        // Preparar el contenido del archivo

        $locale = $request->input('locale');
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
            'translation_records.tag as original_tag',
            'translation_records.value as original_value',
            DB::raw('COALESCE(rl.value, "") as local_value'),
            DB::raw('COALESCE(ar.value, "") as account_value'),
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
        ->where('translation_records.locale', '=', 'en')->limit(100)->get();

        $fileContent = '';
        foreach ($translatedRecords as $record) {
            $value = $record->account_value ?? $record->local_value ?? $record->original_value;
            $fileContent .= "{$record->original_tag}={$value}\r\n";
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

    public function validLocales(){
        return [
            'es',
            'es_mx',
            'en',
            'cn_simplied',
            'cn_traditional',
            'de',
            'fr',
            'it',
            'jp',
            'pl',
            'pt',
            'kr'
        ];
    }

    
}
