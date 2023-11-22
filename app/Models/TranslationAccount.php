<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class TranslationAccount extends Model
{
    protected $table = 'translation_accounts';  // Especifica el nombre de la tabla (esto es opcional si el nombre de la tabla sigue las convenciones de Laravel)

    // Estos campos se pueden asignar masivamente
    protected $fillable = ['account_name', 'translation_hash', 'admin_token'];


    public static function getAllAccountsCatalogsInfo($limit = false)
    {
        $catalogs = TranslationAccount::select(DB::raw('COUNT(*) as no_records'), 'account_name', 'translation_hash', DB::raw('MAX(rl.updated_at) as last_update'), 'locale')
        ->join('translation_account_records as rl', function ($join) {
            $join->on('translation_accounts.id_account', '=', 'rl.id_account');
        })
        ->where('public', 1)
        ->groupBy('translation_accounts.id_account', 'rl.locale')
        ->orderBy('last_update', 'DESC');
        if ($limit) {
            $catalogs = $catalogs->limit($limit);
        }
        $catalogs = $catalogs->get();

        return $catalogs;
    }
}
