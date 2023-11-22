<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Cookie;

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