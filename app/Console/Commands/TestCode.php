<?php

namespace App\Console\Commands;

use App\Models\TranslationRecord;
use Illuminate\Console\Command;

class TestCode extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:code';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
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
        $record = TranslationRecord::where('id_record', 1331526)->get()->first();
        dump($record);
        $data = file_get_contents('https://translate.google.es/?sl=en&tl=es&text='.str_replace(['&'],['%26'],urlencode($record->value)).'&op=translate');
        dump($data);
    }
}
