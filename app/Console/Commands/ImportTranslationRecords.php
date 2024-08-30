<?php

namespace App\Console\Commands;

use App\Models\TranslationLocale;
use Illuminate\Support\Facades\DB;
use Illuminate\Console\Command;
use App\Models\TranslationRecord;


class ImportTranslationRecords extends Command
{
    protected $signature = 'import:translation-records {file} {locale=en}';
    protected $description = 'Import translation records from a .txt file';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $filePath = $this->argument('file');
        $locale = $this->argument('locale');

        if (TranslationLocale::where('locale', $locale)->doesntExist()) {
            $this->error("Locale $locale is not supported.");
            return;
        }

        if (filter_var($filePath, FILTER_VALIDATE_URL) !== false) {
            // Es una URL válida, intenta obtener el contenido
            $content = @file_get_contents($filePath);
            $content = str_replace("\xEF\xBB\xBF", '', $content);
            
            if ($content === false) {
                $this->error("Unable to retrieve content from the URL.");
                return;
            }
            
            // Procede a procesar $content como si fuera un archivo local
            $lines = explode("\n", $content);
        } elseif (file_exists($filePath) && is_readable($filePath)) {
            // Es una ruta de archivo local válida, procede como antes
            $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        } else {
            $this->error("File does not exist or is not readable.");
            return;
        }
    
        $chunks = array_chunk($lines, 10000);
        $date = now();
        $chunkCounter = 1;
        foreach ($chunks as &$chunk) {
            /*if ($chunkCounter > 1) {
                $chunkCounter++;       
                continue;
            }*/
            $translations = [];
            $tags = [];
            foreach ($chunk as $line) {
                if(!empty(trim($line))){
                    $parts = explode('=', $line, 2);
                    if (count($parts) < 2) {
                        continue;
                    }
                    $record_tag = \UConverter::transcode(trim($parts[0]), 'UTF-8', 'UTF-8');
                    $record_value = $parts[1];
                    $tags[] = $record_tag;
                    $translations[] = [
                        'locale' => $locale,
                        'tag' => $record_tag,
                        'value' => \UConverter::transcode($record_value, 'UTF-8', 'UTF-8'),
                        'created_at' => $date,
                        'updated_at' => $date
                    ];
                }
            }

            $existingValues = TranslationRecord::where('locale', $locale)
                ->whereIn('tag', $tags) 
                ->select('tag', 'locked','value')->get();

            //$query = vsprintf(str_replace(array('?'), array('\'%s\''), $existingValues->toSql()), $existingValues->getBindings());
            //dump($query);

            $existingValues = $existingValues->map(function ($result) {
                $cleanedTag = strtolower(str_replace("\xEF\xBB\xBF", '', $result->tag));
                return [
                    'tag' => $cleanedTag,
                    'locked' => $result->locked,
                    'value' => $result->value,
                ];
            })->keyBy('tag')->toArray();
            
            $filteredTranslations = array_filter($translations, function ($newTranslation) use ($existingValues) {
                $translation_key = strtolower($newTranslation['tag']);
                if (isset($existingValues[$translation_key])) {
                    $existingValue = $existingValues[$translation_key];
                    if (!$existingValue['locked']) {
                        return $newTranslation['value'] != $existingValue['value'];
                    }
                }
                return true;
            });

            //$this->info('Going to process chunk '.$chunkCounter);
            $chunkCounter++;

            // Realiza el upsert solo con los registros que han cambiado
            if (count($filteredTranslations)){
                TranslationRecord::upsert(
                    $filteredTranslations,
                    ['tag', 'locale'],
                    ['value', 'updated_at']
                );
            }
            

            $chunk = [];
        }

        $inserted = TranslationRecord::where('updated_at', '=', $date)
        ->where('locale', '=', $locale)
        ->count();

        if ($locale == 'en') {
            DB::table('translation_records as r1')
            ->join('translation_records as r2', 'r1.tag', '=', 'r2.tag')
            ->where('r1.locale', '!=', 'en')
            ->where('r2.locale', '=', 'en')
            ->update(['r1.tag' => DB::raw('r2.tag')]);
        }
        
        $this->info($inserted .' Translation records imported successfully for '.$locale.'!');
    }

    function contieneCaracteresEspeciales($cadena) {
        // Define una expresión regular que coincide con caracteres no alfanuméricos
        $patron = '/[^a-zA-Z0-9 ]+/';
    
        // Utiliza la función preg_match para buscar coincidencias en la cadena
        if (preg_match($patron, $cadena)) {
            return true; // La cadena contiene caracteres especiales
        } else {
            return false; // La cadena no contiene caracteres especiales
        }
    }

}