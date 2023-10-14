<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TranslationRecord;

class TranslateRecords extends Command
{
    protected $signature = 'translate:records {locale=es}';
    protected $description = 'Translate records to the specified locale using DeepL';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $locale = $this->argument('locale');
        $deepL  = new \DeepL\Translator(env('DEEPL_API_KEY'));

        $subQuery = TranslationRecord::where('locale', $locale)
        ->select('tag');

        // Obtener registros en inglés que aún no tienen traducción en el idioma especificado
        $query = TranslationRecord::from('translation_records as r1')
        ->distinct()
        ->leftJoin('translation_records as r2', function ($join) use ($locale) {
            $join->on('r1.tag', '=', 'r2.tag')
                 ->where('r2.locale', $locale);
        })
        ->where(function ($query) use ($subQuery) {
            $query->where('r1.value', '<>', '')
                  ->where('r1.locale', 'en')
                  ->whereNotIn('r1.tag', $subQuery);
        })
        ->orWhere(function ($query) {
            $query->where('r2.value', '')
                  ->where('r1.value', '<>', '');
        })
        ->select('r1.*'); // Si quieres seleccionar solo los campos de r1
        $original_translations = $query->get();

        $records_chunks = $original_translations->chunk(100);

        foreach ($records_chunks as $records) {
            $translations = [];
            // Translatar cada registro
            $values = $records->map(function ($record) {
                //Replace \n with <br>
                $record->value = str_replace("\\n", "<br>", $record->value);
                return $record->value;
            })->values()->toArray();
            
            $tags = $records->map(function ($record) {
                return $record->tag;
            })->values()->toArray();

            $translatedValues = $deepL->translateText(
                $values, 
                'en', 
                $locale,
                [
                    'tag_handling' => 'xml',
                ]);

            foreach ($translatedValues as $key => $translatedValue) {
                //Replace <br> with \n
                $translatedValue->text = str_replace("<br>", "\\n", $translatedValue->text);
                $translations[] = [
                    'locale' => $locale,
                    'tag' => trim($tags[$key]),
                    'value' => trim($translatedValue->text),
                    'created_at' => now(),
                    'updated_at' => now()
                ];
            }
            TranslationRecord::upsert(
                $translations,
                ['tag', 'locale'],
                ['value', 'updated_at']
            );
        }

        $this->info('Records translated successfully using DeepL!');
    }
}