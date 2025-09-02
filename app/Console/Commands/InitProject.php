<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class InitProject extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'init-project';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Initializing project...');

        $databaseFile = fopen('database/database.sqlite', 'w');

        Artisan::call('key:generate');

        Artisan::call('refresh-project');

        $this->info('Project initialized successfully!');

        // Optionally, you can return a status code
        return 0; // 0 indicates success
    }
}
