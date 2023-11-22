<?php

namespace App\Models;

use App\Helpers\GeneralHelper;
use Illuminate\Database\Eloquent\Model;

use App\Models\TranslationAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TranslationRecord extends Model
{
    protected $table = 'translation_records';  // Especifica el nombre de la tabla (esto es opcional si el nombre de la tabla sigue las convenciones de Laravel)
    protected $primaryKey = 'id_record';
    // Estos campos se pueden asignar masivamente
    protected $fillable = ['locale', 'tag', 'value', 'locked'];


    protected static function getTranslationsRecordsQuery(Request $request) {
        $orderby = $request->input('orderby');
        $filters = $request->input('filters');
        $locale = $request->input('locale');
        $searchText = $request->input('search', '');
        $excludeText = $request->input('exclude', '');

        if (!$locale || !in_array($locale, GeneralHelper::validLocales())) {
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
            $tagValue = GeneralHelper::extractTagValue($searchText);

            if (empty($tagValue['tag']) && empty($tagValue['value'])) {
                $translatedRecords->where(function($query) use ($searchText) {
                    $query->where('translation_records.tag', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('translation_records.value', 'LIKE', '%' . $searchText . '%')
                        ->orWhere('rl.value', 'LIKE', '%' . $searchText . '%')
                        ->orWhere(DB::raw('COALESCE(ar.value, "")'), 'LIKE', '%' . $searchText . '%');
                });
            } else {
                if (!empty($tagValue['tag'])) {
                    $translatedRecords->where('translation_records.tag', 'LIKE', '%' . $tagValue['tag'] . '%');
                }
                if (!empty($tagValue['value'])) {
                    $translatedRecords->where(function($query) use ($tagValue) {
                        $query->where('translation_records.value', 'LIKE', '%' . $tagValue['value'] . '%')
                            ->orWhere('rl.value', 'LIKE', '%' . $tagValue['value'] . '%')
                            ->orWhere(DB::raw('COALESCE(ar.value, "")'), 'LIKE', '%' . $tagValue['value'] . '%');
                    });
                }
            }
        }
        if (!empty($excludeText)) {
            $tagValue = GeneralHelper::extractTagValue($excludeText);

            if (empty($tagValue['tag']) && empty($tagValue['value'])) {
                $translatedRecords->where('translation_records.tag', 'NOT LIKE', '%' . $excludeText . '%')
                ->where('translation_records.value', 'NOT LIKE', '%' . $excludeText . '%')
                ->where(DB::raw('COALESCE(rl.value, "")'), 'NOT LIKE', '%' . $excludeText . '%')
                ->where(DB::raw('COALESCE(ar.value, "")'), 'NOT LIKE', '%' . $excludeText . '%');
            } else {
                if (!empty($tagValue['tag'])) {
                    $translatedRecords->where('translation_records.tag', 'NOT LIKE', '%' . $tagValue['tag'] . '%');
                }
                if (!empty($tagValue['value'])) {
                    $translatedRecords->where('translation_records.value', 'NOT LIKE', '%' . $tagValue['value'] . '%')
                        ->where(DB::raw('COALESCE(rl.value, "")'), 'NOT LIKE', '%' . $tagValue['value'] . '%')
                        ->where(DB::raw('COALESCE(ar.value, "")'), 'NOT LIKE', '%' . $tagValue['value'] . '%
                    ');
                }
            }
        }
        if ($filters) {
            foreach ($filters as $filter => $val){
                if ($val == 'true' && in_array($filter, GeneralHelper::validFilters())) {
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
}