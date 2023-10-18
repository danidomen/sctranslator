<?php

namespace App\Console\Commands;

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

        if (filter_var($filePath, FILTER_VALIDATE_URL) !== false) {
            // Es una URL válida, intenta obtener el contenido
            $content = @file_get_contents($filePath);
            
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
    
        $chunks = array_chunk($lines, 1000);
        $date = now();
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
                    'locale' => $locale,
                    'tag' => $record_tag,
                    'value' => $record_value,
                    'created_at' => $date,
                    'updated_at' => $date
                ];
            }

            $existingValues = TranslationRecord::where('locale', $locale)
                ->whereIn('tag', $tags) 
                ->pluck('value')
                ->toArray();

            $filteredTranslations = array_filter($translations, function ($newTranslation) use ($existingValues) {
                return !in_array($newTranslation['value'], $existingValues);
            });

            // Realiza el upsert solo con los registros que han cambiado
            TranslationRecord::upsert(
                $filteredTranslations,
                ['tag', 'locale'],
                ['value', 'updated_at']
            );

            $chunk = [];
        }

        $inserted = TranslationRecord::where('updated_at', '=', $date)
        ->where('locale', '=', $locale)
        ->count();
        
        $this->info($inserted .' Translation records imported successfully for '.$locale.'!');
    }

}