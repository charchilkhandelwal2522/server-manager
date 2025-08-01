<?php

namespace Modules\ServerManager\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ActivateModuleCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'servermanager:activate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Activate Server Manager Module';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Activating Server Manager Module...');

        // Run migrations
        $this->info('Running migrations...');
        Artisan::call('module:migrate', ['module' => 'ServerManager']);

        // Publish assets
        $this->info('Publishing assets...');
        Artisan::call('module:publish', ['module' => 'ServerManager']);

        $this->info('Server Manager Module activated successfully!');
        
        return 0;
    }
} 