<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cookie;
use App\Models\TranslationLocale;

class GeneralHelper
{
    public static function validFilters(){
        return [
            'modified',
            'empty',
            'pending',
            'reviewed',
        ];
    }

    public static function translationLocales () {  
        $locales = TranslationLocale::all();

        return $locales->keyBy('locale')->toArray();
    }

    public static function validLocales(){
        return array_keys(self::translationLocales());
    }

    public static function extractTagValue($texto) {
        $resultado = [
            'original' => $texto,
            'tag' => '',
            'value' => ''
        ];
    
        $posicionTag = strpos($texto, 'tag:');
        $posicionValue = strpos($texto, 'value:');

        // Verificar la presencia de 'tag:' y 'value:' en el texto
        if ($posicionTag !== false || $posicionValue !== false) {
            // Si 'tag' está presente y antes que 'value'
            if ($posicionTag !== false && ($posicionValue === false || $posicionTag < $posicionValue)) {
                // Obtener el valor de 'tag'
                $inicioTag = $posicionTag + strlen('tag:');
                $finTag = $posicionValue !== false ? $posicionValue : strlen($texto);
                $resultado['tag'] = trim(substr($texto, $inicioTag, $finTag - $inicioTag));
                
                // Si 'value' está después de 'tag', obtener el valor de 'value'
                if ($posicionValue !== false) {
                    $inicioValue = $posicionValue + strlen('value:');
                    $finValue = strlen($texto);
                    $resultado['value'] = trim(substr($texto, $inicioValue));
                }
            } else {
                // Obtener el valor de 'value'
                $inicioValue = $posicionValue + strlen('value:');
                $finValue = $posicionTag !== false ? $posicionTag : strlen($texto);
                $resultado['value'] = trim(substr($texto, $inicioValue, $finValue - $inicioValue));
                
                // Si 'tag' está después de 'value', obtener el valor de 'tag'
                if ($posicionTag !== false) {
                    $inicioTag = $posicionTag + strlen('tag:');
                    $finTag = strlen($texto);
                    $resultado['tag'] = trim(substr($texto, $inicioTag));
                }
            }
        }

        return $resultado;
    }

    public static function generateTranslationCookie($cookieValue) {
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
}