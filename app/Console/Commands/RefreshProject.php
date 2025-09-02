<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class RefreshProject extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'refresh-project';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Runs refresh, seed and factories all in one go!';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('migrate:refresh', ['--seed' => true]);
        /* $this->call('db:seed', ['--class' => 'FactorySeeder']); */
        $this->info('Project refreshed successfully!');
    }
}
