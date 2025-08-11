<?php

namespace Modules\ServerManager\Console;

use Illuminate\Console\Command;
use Modules\ServerManager\Database\Seeders\ServerProviderSeeder;

class SeedProvidersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'servermanager:seed-providers {--company-id= : Specific company ID to seed providers for}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed server providers data for ServerManager module';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to seed server providers...');

        try {
            $seeder = new ServerProviderSeeder();

            if ($this->option('company-id')) {
                $companyId = $this->option('company-id');
                $this->info("Seeding providers for company ID: {$companyId}");
                $seeder->seedProvidersForCompany($companyId);
            } else {
                $this->info('Seeding providers for all companies...');
                $seeder->run();
            }

            $this->info('Server providers seeded successfully!');
            $this->info('Providers include:');
            $this->info('- Cloud hosting providers (AWS, GCP, Azure, DigitalOcean, etc.)');
            $this->info('- Traditional web hosting (Bluehost, HostGator, SiteGround, etc.)');
            $this->info('- Domain registrars (GoDaddy, Namecheap, Google Domains, etc.)');
            $this->info('- Managed WordPress hosting (WP Engine, Kinsta, Flywheel, etc.)');
            $this->info('- Enterprise hosting (Rackspace, OVHcloud, Hetzner, etc.)');
            $this->info('- CDN and edge computing (Cloudflare, Fastly, Akamai, etc.)');
            $this->info('- Email hosting (Google Workspace, Microsoft 365, Zoho Mail, etc.)');
            $this->info('- Database hosting (MongoDB Atlas, PlanetScale, Supabase, etc.)');

        } catch (\Exception $e) {
            $this->error('Error seeding providers: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
