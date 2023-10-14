<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TranslationRecord;

class FixTranslatedRecords extends Command
{
    protected $signature = 'fix-translated:records {locale=es}';
    protected $description = 'Fix the transtaled records';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $locale = $this->argument('locale');
        // Obtener registros en inglés y español que contengan el carácter '~'
        $englishRecords = TranslationRecord::where('locale', 'en')
        ->where('value', 'LIKE', '%~%')
        ->get();

        $translations = [];
        foreach ($englishRecords as $englishRecord) {
            // Obtener el valor en español del registro
            $langRecord = TranslationRecord::where('locale', $locale)
            ->where('tag', $englishRecord->tag)
            ->first();

            // Si el valor en español del registro existe, actualizar el valor en inglés con el valor en español
            if ($langRecord) {
                $updatedValue = $langRecord->value;
                // Extraer subcadenas que comienzan con ~ y terminan con )
                preg_match_all('/~[^)]+\)/', $englishRecord->value, $englishMatches);
                preg_match_all('/~[^)]+\)/', $langRecord->value, $spanishMatches);

                // Por cada coincidencia en español, reemplaza con la correspondiente en inglés
                for ($i = 0; $i < count($spanishMatches[0]); $i++) {
                    if (isset($englishMatches[0][$i])) {
                        $updatedValue = str_replace($spanishMatches[0][$i], $englishMatches[0][$i], $updatedValue);
                    }
                }

                $translations[] = [
                    'locale' => $locale,
                    'tag' => trim($langRecord->tag),
                    'value' => trim($updatedValue),
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
        }

        $chunks = array_chunk($translations, 1000);
        foreach ($chunks as $chunk) {
            TranslationRecord::upsert(
                $chunk,
               ['tag', 'locale'],
               ['value', 'updated_at']
            );
        }
        echo "Registros modificados con éxito!";
    }
}
