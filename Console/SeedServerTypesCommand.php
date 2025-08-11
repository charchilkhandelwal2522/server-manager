<?php

namespace Modules\ServerManager\Console;

use Illuminate\Console\Command;
use Modules\ServerManager\Database\Seeders\ServerTypeSeeder;

class SeedServerTypesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'servermanager:seed-server-types {--company-id= : Specific company ID to seed server types for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed server types data for ServerManager module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to seed server types...');

        try {
            $seeder = new ServerTypeSeeder();

            if ($this->option('company-id')) {
                $companyId = $this->option('company-id');
                $this->info("Seeding server types for company ID: {$companyId}");
                $seeder->seedServerTypesForCompany($companyId);
            } else {
                $this->info('Seeding server types for all companies...');
                $seeder->run();
            }

            $this->info('Server types seeded successfully!');
            $this->info('Server types include:');
            $this->info('- Shared Hosting (Basic, Business, Premium)');
            $this->info('- VPS Hosting (Managed, Unmanaged, SSD)');
            $this->info('- Dedicated Servers (Managed, Unmanaged, High Performance)');
            $this->info('- Cloud Hosting (VPS, Dedicated, Multi-Cloud)');
            $this->info('- WordPress Hosting (Managed, WooCommerce)');
            $this->info('- Application Hosting (Node.js, Python, PHP, Java, Ruby)');
            $this->info('- Database Hosting (MySQL, PostgreSQL, MongoDB)');
            $this->info('- Email Hosting (Exchange, Google Workspace)');
            $this->info('- CDN and Edge Computing');
            $this->info('- Game Server Hosting (Minecraft)');
            $this->info('- Development and Testing Environments');
            $this->info('- Backup and Storage Hosting');
            $this->info('- Enterprise Solutions (Colocation, Hybrid)');
            $this->info('- Specialized Hosting (Reseller, White Label, High Availability)');

        } catch (\Exception $e) {
            $this->error('Error seeding server types: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
