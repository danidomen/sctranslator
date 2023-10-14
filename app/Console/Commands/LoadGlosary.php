<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LoadGlosary extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'command:name';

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

        /*
        Crusader Industries
        Drake Interplanetary
        Banu
        Argo RAFT
        Argo Astronautics
        Arena Commander
        Star Marine
        RAFT
        MPUV Cargo
        Anvil Aerospace
        Hawk
        Ballista
        Anvil
        Vanguard Hoplite
        Vanguard Harbinger
        Hoplite
        Harbinger
        Idris-P
        Aegis Dynamics
        MISC
        Odyssey
        MISC Hull B
        Crusader
        New Babbage
        Spirit
        RSI Galaxy
        RSI Constellation
        Constellation Phoenix
        Constellation Phoenix Emerald
        Constellation Taurus
        Constellation Andromeda
        Constellation Aquila
        */
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        return 0;
    }
}
