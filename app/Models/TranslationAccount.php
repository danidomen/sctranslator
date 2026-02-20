<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TranslationAccount extends Model
{
    protected $table = 'translation_accounts';

    protected $primaryKey = 'id_account';

    protected $fillable = ['account_name', 'translation_hash', 'admin_token', 'review_token', 'public'];

    public function users()
    {
        return $this->belongsToMany(
            User::class,
            'translation_account_users',
            'account_id',   // foreignPivotKey: columna pivot que referencia a TranslationAccount
            'user_id',      // relatedPivotKey: columna pivot que referencia a User
            'id_account',
            'id'
        )
            ->withPivot('role')
            ->withTimestamps();
    }

    public function accountUsers()
    {
        return $this->hasMany(TranslationAccountUser::class, 'account_id', 'id_account');
    }

    public function records()
    {
        return $this->hasMany(TranslationAccountRecord::class, 'id_account', 'id_account');
    }

    /**
     * Get locale counts (locale => count) for this account.
     */
    public function getLocaleCounts(): array
    {
        return TranslationAccountRecord::where('id_account', $this->id_account)
            ->selectRaw('locale, count(*) as count')
            ->groupBy('locale')
            ->pluck('count', 'locale')
            ->toArray();
    }

    public static function getAllAccountsCatalogsInfo($limit = false)
    {
        $catalogs = TranslationAccount::select(DB::raw('records as no_records'), 'last_7_days_records', 'account_name', 'translation_hash', 'last_update', 'locale')
        ->join('translation_account_locales_cache as rl', function ($join) {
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
