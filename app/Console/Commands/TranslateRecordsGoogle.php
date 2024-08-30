<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TranslationRecord;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;

class TranslateRecordsGoogle extends Command
{
    protected $signature = 'translate:records-google {locale=es} {type=modified} ';
    protected $description = 'Translate records to the specified locale using Google';
    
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
        $client = new Client([
            'base_uri' => 'https://translation.googleapis.com',
        ]);

        $date = now();

        $apiKey = env('GOOGLE_API_KEY');
        $targetLanguage = $locale;
        $sourceLanguage = 'en';

        $missingTranslations = TranslationRecord::where('locale', 'en')
        ->whereNotExists(function ($query) use ($locale) {
            $query->select(DB::raw(1))
                ->from('translation_records as tr_es')
                ->whereRaw('tr_es.tag = translation_records.tag')
                ->where('tr_es.locale', $locale);
        })
        ->get();

        

        if ($this->argument('type') == 'modified') {
            $modifiedTranslations = TranslationRecord::where('locale', 'en')
            ->whereExists(function ($query) use ($locale) {
                    $query->select(DB::raw(1))
                        ->from('translation_records as tr_es')
                        ->whereRaw('tr_es.tag = translation_records.tag')
                        ->where('tr_es.locale', $locale)
                        ->where('tr_es.value', '!=', '')
                        ->where('translation_records.updated_at', '>', DB::raw('tr_es.updated_at'));
                }
            )->get();

            $missingTranslations = $modifiedTranslations;
        }

        $missingTranslationsChunks = $missingTranslations->chunk(20);
        foreach ($missingTranslationsChunks as $missingTranslationsChunk) {

            $translations = [];
            $missingValues = $missingTranslationsChunk->map(function ($translation) {
                return preg_replace('/(~[^)]+\))/i', '<span translate="no">$1</span>', $translation->value);
            })->toArray();
    
            $response = $client->post('/language/translate/v2', [
                'json' => [
                    'q' => array_values($missingValues),
                ],
                'query' => [
                    'key' => $apiKey,
                    'target' => $targetLanguage,
                    'source' => $sourceLanguage,
                ]
            ]);
    
            $translatedRecord = json_decode($response->getBody(), true);
            $missingTranslationsArray = array_values($missingTranslationsChunk->toArray());
            foreach ($missingTranslationsArray as $key => $missingTranslation) {
                $value = $translatedRecord['data']['translations'][$key]['translatedText'];
                $value = preg_replace('/<span translate="no">(.*?)<\/span>/i', '$1', $value);
                $translations[] = [
                    'locale' => $locale,
                    'tag' => $missingTranslation['tag'],
                    'value' => \UConverter::transcode($value, 'UTF-8', 'UTF-8'),
                    'created_at' => $date,
                    'updated_at' => $date
                ];
            }

            TranslationRecord::upsert(
                $translations,
                ['tag', 'locale'],
                ['value', 'updated_at']
            );
        }

        $inserted = TranslationRecord::where('updated_at', '=', $date)
        ->where('locale', '=', $locale)
        ->count();

        $this->info($inserted .' Translation records translated successfully for '.$locale.'!');
    }
}
