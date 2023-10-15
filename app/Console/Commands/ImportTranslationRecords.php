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

        if (!file_exists($filePath) || !is_readable($filePath)) {
            $this->error("File does not exist or is not readable.");
            return;
        }

        $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $translations = [];
        foreach ($lines as $line) {
            if(!empty(trim($line))){
                $parts = explode('=', $line, 2);
                if (count($parts) < 2) {
                    continue;
                }
                $record_tag = trim($parts[0]);
                $record_value = $parts[1];
            }
            $translations[] = [
                'locale' => $locale,
                'tag' => $record_tag,
                'value' => $record_value,
                'created_at' => now(),
                'updated_at' => now()
            ];
        }

        $chunks = array_chunk($translations, 1000);
        foreach ($chunks as $chunk) {
            TranslationRecord::upsert(
                $chunk,
               ['tag', 'locale'],
               ['value', 'updated_at']
            );
        }
        
        $this->info('Translation records imported successfully!');
    }
}