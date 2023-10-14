<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranslationAccount extends Model
{
    protected $table = 'translation_accounts';  // Especifica el nombre de la tabla (esto es opcional si el nombre de la tabla sigue las convenciones de Laravel)

    // Estos campos se pueden asignar masivamente
    protected $fillable = ['account_name', 'translation_hash', 'admin_token'];
}
