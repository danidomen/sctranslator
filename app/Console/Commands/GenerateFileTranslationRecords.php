<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\TranslationRecord;
use Illuminate\Support\Facades\Storage;

class GenerateFileTranslationRecords extends Command
{
    protected $signature = 'generate-file:records {locale=es}';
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
        // Obtener registros del locale específico
        $records = TranslationRecord::where('locale', $locale)->get();

        // Preparar el contenido del archivo
        $fileContent = '';
        foreach ($records as $record) {
            $fileContent .= "{$record->tag}={$record->value}\r\n";
        }

        // Añadir BOM para UTF-8
        $bom = chr(239) . chr(187) . chr(191);
        $contentWithBom = $bom . $fileContent;

        // Escribir el contenido al archivo
        Storage::disk('local')->put("../public/inis/global_{$locale}.ini", $contentWithBom);

        echo "Archivo global_{$locale}.ini creado con éxito!";
    }
}
