<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ImportTranslationRecordsGlobal extends Command
{
    protected $signature = 'import:translation-records:global';
    protected $description = 'Import translation records for multiple locales';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $global_locales = [
            [
                'locale' => 'en',
                'url' => 'https://raw.githubusercontent.com/Dymerz/StarCitizen-Localization/main/data/Localization/english/global.ini'
            ],
            [
                'locale' => 'fr',
                'url' => 'https://raw.githubusercontent.com/Dymerz/StarCitizen-Localization/main/data/Localization/french_(france)/global.ini'
            ],
            [
                'locale' => 'de',
                'url' => 'https://raw.githubusercontent.com/Dymerz/StarCitizen-Localization/main/data/Localization/german_(germany)/global.ini'
            ],
            [
                'locale' => 'it',
                //'url' => 'https://raw.githubusercontent.com/Dymerz/StarCitizen-Localization/main/data/Localization/italian_(italy)/global.ini'
                'url' => 'https://drive.google.com/uc?export=download&id=1nS6AvSXgctANr-enrFg5XkZVUdY4N5qH'
            ],
            [
                'locale' => 'br',
                'url' => 'https://raw.githubusercontent.com/Dymerz/StarCitizen-Localization/main/data/Localization/portuguese_(brazil)/global.ini'
            ],
            [
                'locale' => 'ua',
                'url' => 'https://raw.githubusercontent.com/Vova-Bob/SC_localization_UA/main/Data/Localization/korean_(south_korea)/global.ini'
            ],
            [
                'locale' => 'ru',
                'url' => 'https://github.com/n1ghter/StarCitizenRu/raw/master/data/Localization/korean_(south_korea)/global.ini'
            ],
            [
                'locale' => 'es_ca',
                'url' => 'https://raw.githubusercontent.com/ildirda/Catalanitzador-Star-Citizen/main/global.ini'
            ]
            
            /*[
                'locale' => 'es',
                'url' => 'https://raw.githubusercontent.com/Dymerz/StarCitizen-Localization/main/data/Localization/spanish_(spain)/global.ini'
            ]*/

        ];

        foreach ($global_locales as $locale) {
            $this->info("Importing translation records for {$locale['locale']} locale...");
            $this->call('import:translation-records', [
                'file' => $locale['url'],
                'locale' => $locale['locale'],
            ]);
        }

        $this->info('Bulk import completed.');
    }
}
