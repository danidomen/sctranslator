<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TranslationAccountRecord extends Model
{
    protected $table = 'translation_account_records';  // Especifica el nombre de la tabla (esto es opcional si el nombre de la tabla sigue las convenciones de Laravel)
    protected $primaryKey = 'id_account_record';

    // Estos campos se pueden asignar masivamente
    protected $fillable = ['locale', 'tag', 'value','id_account'];
}
